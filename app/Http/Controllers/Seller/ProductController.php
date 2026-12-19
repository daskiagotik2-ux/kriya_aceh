<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkUpdateStockRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\WebpImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'buyer') {
            return redirect()->route('seller.apply');
        }

        $seller = $request->user()->sellerProfile;

        if ($seller?->status !== 'approved') {
            return view('seller.products.access-status', compact('seller'));
        }

        Gate::authorize('bulkUpdateStocks', Product::class);

        return view('seller.products.index', [
            'products' => $request->user()->sellerProfile->products()->with('category', 'images', 'variants')->latest()->paginate(12),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'buyer') {
            return redirect()->route('seller.apply');
        }

        $seller = $request->user()->sellerProfile;

        if ($seller?->status !== 'approved') {
            return view('seller.products.access-status', compact('seller'));
        }

        Gate::authorize('bulkUpdateStocks', Product::class);

        return view('seller.products.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(StoreProductRequest $request, WebpImageService $images): RedirectResponse
    {
        $data = $request->validated();
        $product = DB::transaction(function () use ($data, $request, $images) {
            $attributes = $this->productAttributes($data);
            $product = $request->user()->sellerProfile->products()->create([
                ...$attributes,
                'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(6)),
            ]);
            $this->syncVariants($product, $data['variants'] ?? []);
            foreach ($request->file('images', []) as $index => $image) {
                $product->images()->create([...$images->store($image, 'products'), 'is_primary' => $index === 0]);
            }

            return $product;
        });

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product): View
    {
        Gate::authorize('update', $product);

        return view('seller.products.edit', ['product' => $product->load('images', 'variants'), 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(StoreProductRequest $request, Product $product, WebpImageService $images): RedirectResponse
    {
        Gate::authorize('update', $product);
        $data = $request->validated();
        DB::transaction(function () use ($request, $data, $product, $images) {
            $product->update($this->productAttributes($data));
            $this->syncVariants($product, $data['variants'] ?? []);
            $existing = collect($data['existing_images'] ?? [])->map(fn ($id) => (int) $id);
            foreach ($product->images as $image) {
                if (! $existing->contains($image->id)) {
                    $this->deleteImageFiles($image);
                    $image->delete();
                }
            }
            $uploadedImages = $request->file('images', []);
            if ($uploadedImages !== []) {
                $product->images()->update(['is_primary' => false]);
                foreach ($uploadedImages as $index => $image) {
                    $product->images()->create([
                        ...$images->store($image, 'products'),
                        'is_primary' => $index === 0,
                    ]);
                }
            }
            if (! $product->images()->where('is_primary', true)->exists()) {
                $product->images()->oldest()->first()?->update(['is_primary' => true]);
            }
        });

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function storeImage(Request $request, Product $product, WebpImageService $images): JsonResponse
    {
        Gate::authorize('update', $product);
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'image.required' => 'Pilih foto yang ingin diunggah.',
            'image.image' => 'File yang dipilih harus berupa gambar.',
            'image.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);
        abort_if($product->images()->count() >= 6, 422, 'Maksimal 6 foto untuk setiap produk.');

        $storedImage = $images->store($validated['image'], 'products');
        $databaseSaved = false;
        $makePrimary = (bool) ($validated['is_primary'] ?? false);

        try {
            $productImage = DB::transaction(function () use ($product, $storedImage, $makePrimary) {
                $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
                abort_if($lockedProduct->images()->count() >= 6, 422, 'Maksimal 6 foto untuk setiap produk.');
                $makePrimaryImage = $makePrimary || ! $lockedProduct->images()->where('is_primary', true)->exists();
                if ($makePrimaryImage) {
                    $lockedProduct->images()->update(['is_primary' => false]);
                }

                return $lockedProduct->images()->create([
                    ...$storedImage,
                    'is_primary' => $makePrimaryImage,
                ]);
            });
            $databaseSaved = true;
        } finally {
            if (! $databaseSaved) {
                Storage::disk('public')->delete([$storedImage['path'], $storedImage['thumbnail_path']]);
            }
        }

        return response()->json([
            'id' => $productImage->id,
            'url' => asset('storage/'.$productImage->thumbnail_path),
            'primary' => $productImage->is_primary,
        ], 201);
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        foreach ($product->images as $image) {
            $this->deleteImageFiles($image);
        }
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    public function bulkUpdateStock(BulkUpdateStockRequest $request): RedirectResponse
    {
        $stocks = $request->validated('stocks');
        DB::transaction(function () use ($request, $stocks): void {
            $products = $request->user()->sellerProfile->products()
                ->whereIn('id', array_keys($stocks))
                ->lockForUpdate()
                ->get();
            abort_unless($products->count() === count($stocks), 404);

            foreach ($products as $product) {
                Gate::authorize('update', $product);
                $product->update(['stock' => (int) $stocks[$product->id]]);
            }
        });

        return back()->with('success', 'Stok produk berhasil diperbarui.');
    }

    private function productAttributes(array $data): array
    {
        $attributes = collect($data)
            ->except('images', 'existing_images', 'variants', 'name_en', 'description_en')
            ->all();

        $attributes['name_translations'] = array_filter([
            'id' => $data['name'],
            'en' => filled($data['name_en'] ?? null) ? trim($data['name_en']) : null,
        ]);
        $attributes['description_translations'] = array_filter([
            'id' => $data['description'],
            'en' => filled($data['description_en'] ?? null) ? trim($data['description_en']) : null,
        ]);

        return $attributes;
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $keptIds = [];
        foreach ($variants as $data) {
            $size = filled($data['size'] ?? null) ? trim($data['size']) : null;
            $color = filled($data['color'] ?? null) ? trim($data['color']) : null;
            if (! $size && ! $color) {
                continue;
            }

            if (! empty($data['id'])) {
                $variant = $product->variants()->findOrFail((int) $data['id']);
                $variant->update(['size' => $size, 'color' => $color]);
                $keptIds[] = $variant->id;
            } else {
                $variant = $product->variants()->create(['size' => $size, 'color' => $color]);
                $keptIds[] = $variant->id;
            }

        }

        if ($keptIds) {
            $product->variants()->whereNotIn('id', $keptIds)->delete();
        } else {
            $product->variants()->delete();
        }
    }

    private function deleteImageFiles(ProductImage $image): void
    {
        if (Str::startsWith($image->path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk('public')->delete(array_filter([$image->path, $image->thumbnail_path]));
    }
}
