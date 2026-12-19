@props(['products', 'campaignKeys' => null])

@php
    $promoPricing = app(\App\Services\PromotionPricingService::class);
    $promoRecords = \App\Models\PromoCampaign::query()->where('is_active', true)->get()->keyBy('key');
    $campaigns = $promoRecords->map(fn ($campaign) => $campaign->toPricingArray());

    if ($campaignKeys !== null) {
        $campaigns = $campaigns->only($campaignKeys);
    }

    $promoBlocks = $campaigns->map(function ($campaign, $key) use ($products, $promoRecords) {
        $record = $promoRecords->get($key);

        return [
            ...$campaign,
            'key' => $key,
            'record' => $record,
            'products' => $products
                ->filter(fn ($product) => in_array($product->category->slug, $campaign['category_slugs'], true))
                ->take(2)
                ->values(),
        ];
    });
@endphp

<section id="promo-kategori" class="promo-category-section scroll-mt-24 bg-surface-raised py-8 sm:py-12 lg:py-16" aria-label="Promo per Kategori" data-reveal-skip>
    @foreach($promoBlocks as $promo)
        @php
            $record = $promo['record'];
            $expired = ! $record || ($record->ends_at && $record->ends_at->isPast());
            $soldOut = $record && $record->quota_remaining === 0;
            $nameParts = explode(' ', $promo['name']);
            $accentWord = array_pop($nameParts);
            $heading = implode(' ', $nameParts);
        @endphp
        <section id="promo-{{ $promo['key'] }}" data-promo-block data-promo-key="{{ $promo['key'] }}" class="promo-editorial-frame mx-auto w-[92%] max-w-[1440px] scroll-mt-28 text-white">
            <div class="promo-corner promo-corner--top-left" aria-hidden="true"><img src="{{ asset('images/motif-aceh.svg') }}" alt=""></div>
            <div class="promo-corner promo-corner--top-right" aria-hidden="true"><img src="{{ asset('images/motif-aceh.svg') }}" alt=""></div>
            <div class="promo-corner promo-corner--bottom-left" aria-hidden="true"><img src="{{ asset('images/motif-aceh.svg') }}" alt=""></div>
            <div class="promo-light promo-light--top" aria-hidden="true"></div>
            <div class="promo-light promo-light--bottom" aria-hidden="true"></div>

            <div class="promo-editorial-content">
                <header class="promo-editorial-header">
                    <div class="promo-mark" aria-hidden="true">
                        <span></span>
                        <svg viewBox="0 0 32 32" fill="none">
                            <path d="M16 2.8c1.9 5.2 4.1 7.4 9.3 9.3-5.2 1.9-7.4 4.1-9.3 9.3-1.9-5.2-4.1-7.4-9.3-9.3 5.2-1.9 7.4-4.1 9.3-9.3Z"/>
                            <path d="M16 18.2c1.2 3.2 2.6 4.6 5.8 5.8-3.2 1.2-4.6 2.6-5.8 5.8-1.2-3.2-2.6-4.6-5.8-5.8 3.2-1.2 4.6-2.6 5.8-5.8Z"/>
                            <path d="M16 10v8m-4-4h8"/>
                        </svg>
                        <span></span>
                    </div>
                    <p class="promo-editorial-kicker">Kategori · {{ $promo['category'] }}</p>
                    <h2 class="promo-editorial-title" aria-label="{{ $promo['name'] }}">{{ $heading }} <span>{{ $accentWord }}</span></h2>
                    <p class="promo-editorial-description">{{ $promo['description'] }}</p>
                    <div class="promo-editorial-status">
                        <span data-promo-badge class="promo-status-badge">{{ $expired ? 'Promo Berakhir' : ($soldOut ? 'Kuota Promo Habis' : $promo['badge']) }}</span>
                        @if($record?->ends_at)
                            <span data-promo-countdown data-ends-at="{{ $record->ends_at->toIso8601String() }}" class="promo-countdown" aria-label="Waktu promo tersisa">
                                <span><b data-countdown-days>00</b> hari</span>
                                <span><b data-countdown-hours>00</b> jam</span>
                                <span><b data-countdown-minutes>00</b> mnt</span>
                                <span><b data-countdown-seconds>00</b> dtk</span>
                            </span>
                        @else
                            <span class="promo-limit-label">{{ $promo['limit_label'] }}</span>
                        @endif
                    </div>
                </header>

                <nav class="promo-filter-bar" aria-label="Filter koleksi songket">
                    <button type="button" class="promo-filter is-active" data-promo-filter="all" aria-pressed="true">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m10 2 2.3 5.7L18 10l-5.7 2.3L10 18l-2.3-5.7L2 10l5.7-2.3L10 2Z"/><path d="m10 7.2 2.8 2.8-2.8 2.8L7.2 10 10 7.2Z"/></svg>
                        Semua
                    </button>
                    <button type="button" class="promo-filter" data-promo-filter="premium" aria-pressed="false">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m10 2 6 3.5v9L10 18l-6-3.5v-9L10 2Z"/><path d="m10 6 3.5 2v4L10 14l-3.5-2V8L10 6Z"/></svg>
                        Songket Premium
                    </button>
                    <button type="button" class="promo-filter" data-promo-filter="motif" aria-pressed="false">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m10 2 2 5 5 2-5 2-2 5-2-5-5-2 5-2 2-5Z"/><path d="m15.5 13 .9 2.1 2.1.9-2.1.9-.9 2.1-.9-2.1-2.1-.9 2.1-.9.9-2.1Z"/></svg>
                        Songket Motif
                    </button>
                    <button type="button" class="promo-filter" data-promo-filter="modern" aria-pressed="false">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 3h5v5H3zM12 3h5v5h-5zM3 12h5v5H3zM12 12h5v5h-5z"/><path d="M8 5.5h4M5.5 8v4m9-4v4M8 14.5h4"/></svg>
                        Songket Modern
                    </button>
                    <a href="{{ route('products.index', ['category' => $promo['category_slugs'][0]]) }}" class="promo-filter-all">
                        Lihat Semua <span aria-hidden="true">&rarr;</span>
                    </a>
                </nav>

                <div class="promo-card-grid" data-promo-card-grid role="region" aria-label="Koleksi promo songket">
                    @foreach($promo['products'] as $product)
                        @php
                            $price = $promoPricing->breakdown($product, 1, $promo, $record);
                            $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                            $imageUrl = \App\Support\ProductImageUrl::for($product, $image);
                            $remaining = $record?->quota_remaining ?? $product->stock;
                            $displayPrice = $price['promo_units'] > 0 ? $price['promo_price'] : $price['base_price'];
                            $discount = $displayPrice < $product->price && $product->price > 0
                                ? (int) round((($product->price - $displayPrice) / $product->price) * 100)
                                : null;
                            $disabled = $expired || $soldOut || $product->stock < 1;
                            $searchable = \Illuminate\Support\Str::lower($product->name.' '.$product->category->name.' '.$product->description);
                        @endphp
                        <article class="promo-product-card" data-promo-product data-promo-search="{{ $searchable }}" data-promo-slide-item="{{ $loop->index }}">
                            <a href="{{ route('products.show', $product) }}" class="promo-product-image-link" aria-label="Lihat {{ $product->name }}">
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="promo-product-image" loading="lazy">
                                @if($discount)
                                    <span class="promo-discount-badge">-{{ $discount }}%</span>
                                @else
                                    <span class="promo-discount-badge">{{ $promo['badge'] }}</span>
                                @endif
                            </a>
                            <button type="button" class="promo-favorite" data-promo-favorite data-promo-product-name="{{ $product->name }}" aria-label="Tambahkan {{ $product->name }} ke favorit" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.8 8.7c0 4.1-8.8 10-8.8 10s-8.8-5.9-8.8-10a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"/></svg>
                            </button>
                            <div class="promo-product-copy">
                                <p class="promo-product-category">Tenun Songket</p>
                                <a href="{{ route('products.show', $product) }}" class="promo-product-name">{{ $product->name }}</a>
                                <div class="promo-product-price">
                                    <span>@money($displayPrice)</span>
                                    @if($price['savings'] > 0)
                                        <del>@money($product->price)</del>
                                    @endif
                                </div>
                                <p class="promo-product-stock">{{ $remaining > 0 ? $remaining.' unit promo tersedia' : 'Promo habis' }}</p>
                                <div class="promo-product-actions">
                                    @if($product->variants_count > 0)
                                        <a href="{{ route('products.show', $product) }}" class="promo-cart-button" @if($disabled) aria-disabled="true" @endif>
                                            {{ $disabled ? ($expired ? 'Promo Berakhir' : ($soldOut ? 'Kuota Habis' : 'Stok Habis')) : 'Pilih Variasi' }}
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('cart.store', $product) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="promo-cart-button" data-promo-add @disabled($disabled)>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.7h8.4a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                {{ $disabled ? ($expired ? 'Promo Berakhir' : ($soldOut ? 'Kuota Habis' : 'Stok Habis')) : 'Tambah ke Keranjang' }}
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('products.show', $product) }}" class="promo-detail-button" aria-label="Lihat detail {{ $product->name }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @for($slot = $promo['products']->count(); $slot < 4; $slot++)
                        <article class="promo-coming-card" data-promo-placeholder data-promo-slide-item="{{ $slot }}">
                            <svg class="promo-textile-icon" viewBox="0 0 100 82" fill="none" aria-hidden="true">
                                <path d="m17 53 24-27 39 15-24 28L17 53Z" stroke="currentColor" stroke-width="1.1"/>
                                <path d="m17 53 4 8 36 16 4-8M41 26l5-6 39 15-5 6M22 56l34 14M26 50l34 14M30 45l34 14M34 40l34 14M38 35l34 14M42 30l34 14M46 28l-5 5m12-2-5 5m12-2-5 5m12-2-5 5m12-2-5 5" stroke="currentColor" stroke-width=".75" opacity=".8"/>
                                <path d="M80 14c1.2 3.2 2.6 4.6 5.8 5.8-3.2 1.2-4.6 2.6-5.8 5.8-1.2-3.2-2.6-4.6-5.8-5.8 3.2-1.2 4.6-2.6 5.8-5.8Z" stroke="currentColor" stroke-width="1"/>
                            </svg>
                            <h3>Karya promo segera hadir</h3>
                            <p>Pantau terus untuk koleksi terbaru kami.</p>
                            <button type="button" class="promo-notify-button" data-promo-notify aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
                                <span>Notifikasikan Saya</span>
                            </button>
                        </article>
                    @endfor
                </div>
                <p class="promo-filter-empty" data-promo-filter-empty role="status" hidden>Tidak ada produk songket yang cocok dengan pilihan ini.</p>

                <footer class="promo-slider-footer">
                    <span></span>
                    <div class="promo-slider-dots" role="group" aria-label="Sorot koleksi promo">
                        @foreach([0, 1, 2] as $slide)
                            <button type="button" data-promo-slide="{{ $slide }}" class="{{ $slide === 0 ? 'is-active' : '' }}" aria-label="Sorot koleksi {{ $slide + 1 }}" aria-pressed="{{ $slide === 0 ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                    <span></span>
                </footer>
            </div>
        </section>
    @endforeach
</section>
