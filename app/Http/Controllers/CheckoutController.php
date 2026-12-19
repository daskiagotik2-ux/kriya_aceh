<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\PromoCampaign;
use App\Models\PromoRedemption;
use App\Services\PromotionPricingService;
use App\Services\SiteSettingsService;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(
        Request $request,
        PromotionPricingService $pricing,
        SiteSettingsService $settings,
    ): View|RedirectResponse {
        abort_if($request->user() && ! in_array($request->user()->role, ['buyer', 'seller'], true), 403);
        $cart = $request->user()
            ? Cart::with(['items.product.seller', 'items.product.category', 'items.product.images', 'items.product.variants', 'items.productVariant'])->firstOrCreate(['user_id' => $request->user()->id])
            : Cart::with(['items.product.seller', 'items.product.category', 'items.product.images', 'items.product.variants', 'items.productVariant'])->firstOrCreate(['session_id' => $request->session()->getId()]);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $cartPricing = $pricing->priceCart($cart->items);
        $promoCampaigns = $cartPricing['records'];
        $cartSubtotal = $cartPricing['subtotal'];
        $promoSavings = $cartPricing['savings'];
        $giftPackaging = $cart->items->contains(
            fn ($item) => ($item->promo_breakdown['campaign']['key'] ?? null) === 'souvenir'
                && $item->promo_breakdown['promo_units'] > 0,
        );

        $addresses = $request->user()?->addresses()->orderByDesc('is_default')->latest()->get() ?? collect();
        $defaultAddress = $addresses->firstWhere('is_default', true);
        $selectedAddress = $addresses->firstWhere('id', (int) old('saved_address_id', $defaultAddress?->id));
        $paymentInstructions = $settings->paymentInstructions();
        $availablePaymentMethods = ['cod'];
        if ($paymentInstructions['bank']['name']
            && $paymentInstructions['bank']['account_name']
            && $paymentInstructions['bank']['account_number']) {
            $availablePaymentMethods[] = 'transfer_bank';
        }
        if ($paymentInstructions['qris_image_url']) {
            $availablePaymentMethods[] = 'qris';
        }
        $paymentMethod = old('payment_method', 'cod');
        if (! in_array($paymentMethod, $availablePaymentMethods, true)) {
            $paymentMethod = 'cod';
        }
        $shippingMethods = config('kriya.shipping_methods');
        $couriers = ['JNE', 'J&T', 'SiCepat', 'Pos Indonesia'];
        $sellerGroups = $cart->items->groupBy(fn ($item) => $item->product->seller_profile_id);
        $shippingBySeller = [];
        $shippingMethodsBySeller = [];
        $shippingPromoUsed = false;
        foreach ($sellerGroups as $sellerId => $items) {
            $freeShipping = $shippingPromoUsed
                ? null
                : $pricing->freeShippingCampaign($items, $request->user()?->id, $promoCampaigns, $request->session()->getId());
            $method = old("shipping_method.{$sellerId}", 'regular');
            $shippingBySeller[$sellerId] = $freeShipping ? 0 : (int) ($shippingMethods[$method]['fee'] ?? 0);
            $shippingMethodsBySeller[$sellerId] = [
                'method' => $method,
                'courier' => old("courier.{$sellerId}", $couriers[0]),
                'free_shipping' => $freeShipping !== null,
            ];
            $shippingPromoUsed = $shippingPromoUsed || $freeShipping !== null;
        }
        $shippingTotal = array_sum($shippingBySeller);
        $cartTotal = $cartSubtotal + $shippingTotal;

        return view('checkout.index', compact(
            'cart',
            'addresses',
            'defaultAddress',
            'selectedAddress',
            'cartSubtotal',
            'promoSavings',
            'giftPackaging',
            'sellerGroups',
            'shippingMethods',
            'shippingMethodsBySeller',
            'couriers',
            'shippingBySeller',
            'shippingTotal',
            'cartTotal',
            'availablePaymentMethods',
            'paymentMethod',
        ));
    }

    public function store(
        CheckoutRequest $request,
        PromotionPricingService $pricing,
        SiteSettingsService $settings,
    ): RedirectResponse {
        abort_if($request->user() && ! in_array($request->user()->role, ['buyer', 'seller'], true), 403);
        $paymentInstructions = $settings->paymentInstructions();
        $paymentMethod = $request->validated('payment_method');
        $paymentMethodAvailable = match ($paymentMethod) {
            'cod' => true,
            'transfer_bank' => (bool) ($paymentInstructions['bank']['name']
                && $paymentInstructions['bank']['account_name']
                && $paymentInstructions['bank']['account_number']),
            'qris' => (bool) $paymentInstructions['qris_image_url'],
            default => false,
        };
        if (! $paymentMethodAvailable) {
            return back()
                ->withErrors(['payment_method' => 'Metode pembayaran belum dikonfigurasi. Hubungi admin.'])
                ->withInput();
        }

        $cartQuery = Cart::with('items.product.seller');
        $cart = $request->user()
            ? $cartQuery->where('user_id', $request->user()->id)->firstOrFail()
            : $cartQuery->where('session_id', $request->session()->getId())->firstOrFail();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }
        $paymentDeadlineAt = $paymentMethod === 'cod'
            ? null
            : now()->addMinutes(max(1, (int) config('payments.deadline_minutes', 1440)));

        $orders = DB::transaction(function () use ($cart, $request, $pricing, $paymentDeadlineAt) {
            $buyer = $request->user();
            $userId = $buyer?->id;
            $guestSessionId = $buyer ? null : $request->session()->getId();
            $orders = collect();
            $promoCampaigns = PromoCampaign::query()->lockForUpdate()->get()->keyBy('key');
            $buyerPromosToRedeem = [];
            $items = $cart->items()->with(['product', 'productVariant'])->lockForUpdate()->get();
            abort_if($items->isEmpty(), 422, 'Keranjang kosong.');
            foreach ($items->groupBy('product_id') as $productItems) {
                $product = $productItems->first()->product()->lockForUpdate()->firstOrFail();
                abort_if(
                    ! $product->is_active || $product->stock < $productItems->sum('quantity'),
                    422,
                    'Stok produk berubah. Periksa kembali keranjang Anda.'
                );
            }

            foreach ($items->groupBy(fn ($item) => $item->product->seller_profile_id) as $sellerId => $sellerItems) {
                $subtotal = 0;
                $pricedItems = [];
                $giftPackaging = false;
                foreach ($sellerItems as $item) {
                    $product = $item->product()->with(['category', 'seller', 'variants'])->lockForUpdate()->firstOrFail();
                    abort_if(! $product->is_active || $product->stock < $item->quantity, 422, 'Stok produk berubah. Periksa kembali keranjang Anda.');
                    abort_unless($product->seller->status === 'approved', 422, 'Toko tidak lagi menerima pesanan.');
                    $variant = $product->variants->firstWhere('id', $item->product_variant_id);
                    abort_if($product->variants->isNotEmpty() && ! $variant, 422, 'Variasi produk di keranjang sudah tidak tersedia.');
                    $campaign = $pricing->campaignFor($product);
                    $campaignRecord = $campaign ? $promoCampaigns->get($campaign['key']) : null;
                    $breakdown = $pricing->breakdown($product, $item->quantity, $campaign, $campaignRecord);
                    $subtotal += $breakdown['total'];
                    $giftPackaging = $giftPackaging
                        || (($campaign['key'] ?? null) === 'souvenir' && $breakdown['promo_units'] > 0);
                    $item->setRelation('product', $product);
                    $pricedItems[] = [$item, $product, $breakdown, $variant?->label];

                    if ($campaign && $campaign['quota_mode'] === 'units' && $breakdown['promo_units'] > 0) {
                        abort_unless($campaignRecord, 422, 'Kuota promo sudah tidak tersedia.');
                        $campaignRecord->decrement('quota_remaining', $breakdown['promo_units']);
                        $campaignRecord->refresh();
                    }
                }

                $freeShippingCampaign = isset($buyerPromosToRedeem['bordir'])
                    ? null
                    : $pricing->freeShippingCampaign($sellerItems, $userId, $promoCampaigns, $guestSessionId);
                $shippingWeightGrams = (int) $sellerItems->sum(fn ($item) => $item->product->weight * $item->quantity);
                $shippingMethod = $request->validated('shipping_method')[$sellerId];
                $shippingMethodConfig = config("kriya.shipping_methods.{$shippingMethod}");
                $shippingCost = $freeShippingCampaign || $shippingMethod === 'pickup'
                    ? 0
                    : (int) $shippingMethodConfig['fee'];
                $order = Order::create([
                    'order_code' => 'KA-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                    'user_id' => $userId,
                    'buyer_name' => $request->validated('buyer_name'),
                    'buyer_email' => $request->validated('buyer_email') ?: $buyer?->email,
                    'buyer_whatsapp' => WhatsApp::normalize($request->validated('buyer_whatsapp')),
                    'seller_profile_id' => $sellerId,
                    'total' => $subtotal + $shippingCost,
                    'shipping_cost' => $shippingCost,
                    'shipping_fee' => $shippingCost,
                    'gift_packaging' => $giftPackaging,
                    'status' => 'pending',
                    'payment_method' => $request->validated('payment_method'),
                    'payment_proof' => null,
                    'payment_deadline_at' => $paymentDeadlineAt,
                    'shipping_address' => $request->validated('shipping_address'),
                    'shipping_province' => $request->validated('shipping_province'),
                    'shipping_city' => $request->validated('shipping_city'),
                    'shipping_district' => $request->validated('shipping_district'),
                    'shipping_village' => $request->validated('shipping_village'),
                    'shipping_postal_code' => $request->validated('shipping_postal_code'),
                    'shipping_method' => $shippingMethod,
                    'seller_note' => $request->validated('seller_note'),
                    'shipping_weight_grams' => $shippingWeightGrams,
                    'shipping_first_kg_fee' => $shippingCost,
                    'shipping_additional_kg_fee' => 0,
                    'courier' => $shippingMethodConfig['requires_courier']
                        ? $request->validated('courier')[$sellerId]
                        : null,
                ]);

                foreach ($pricedItems as [$item, $product, $breakdown, $variantLabel]) {
                    foreach ($pricing->priceSegments($breakdown) as $segment) {
                        $order->items()->create([
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'variant_label' => $variantLabel,
                            'quantity' => $segment['quantity'],
                            'price' => $segment['price'],
                            'promo_campaign_key' => $segment['promo_campaign_key'],
                            'promo_quota_units' => $segment['promo_quota_units'],
                        ]);
                    }
                    $product->decrement('stock', $item->quantity);
                }

                if ($freeShippingCampaign) {
                    $buyerPromosToRedeem[$freeShippingCampaign['key']] ??= $order;
                }

                $orders->push($order);
            }

            foreach ($buyerPromosToRedeem as $campaignKey => $order) {
                $campaign = $promoCampaigns->get($campaignKey);
                abort_unless($campaign && $campaign->quota_remaining > 0, 422, 'Kuota gratis ongkir sudah habis.');
                $campaign->decrement('quota_remaining');
                PromoRedemption::create([
                    'campaign_key' => $campaignKey,
                    'user_id' => $userId,
                    'guest_session_id' => $guestSessionId,
                    'order_id' => $order->id,
                ]);
            }

            $cart->items()->delete();

            return $orders;
        });

        if (! $request->user()) {
            $guestOrderCodes = $request->session()->get('guest_order_codes', []);
            $request->session()->put('guest_order_codes', array_values(array_unique([
                ...$guestOrderCodes,
                ...$orders->pluck('order_code')->all(),
            ])));
        }

        $request->session()->flash('checkout_order_codes', $orders->pluck('order_code')->all());

        return redirect()->route('checkout.success', $orders->first())->with('success', 'Pesanan berhasil dibuat.');
    }

    public function success(Request $request, Order $order): View
    {
        $canView = auth()->check()
            ? $order->user_id === auth()->id()
            : in_array($order->order_code, $request->session()->get('guest_order_codes', []), true);
        abort_unless($canView, 404);
        $checkoutOrderCodes = $request->session()->pull('checkout_order_codes', []);
        $checkoutOrderCodes = array_values(array_unique([
            ...array_filter($checkoutOrderCodes, 'is_string'),
            $order->order_code,
        ]));
        $query = Order::query()->with('seller', 'items')->whereIn('order_code', $checkoutOrderCodes);
        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        } else {
            $query->whereNull('user_id')
                ->whereIn('order_code', $request->session()->get('guest_order_codes', []));
        }
        $orders = $query->orderBy('id')->get();
        $order = $orders->firstWhere('id', $order->id) ?? $order->loadMissing('seller', 'items');

        return view('checkout.success', compact('order', 'orders'));
    }
}
