<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductService
{
    private const CACHE_TTL     = 3600;       // 1 hour
    private const CACHE_PREFIX  = 'products';

    // -------------------------------------------------------------------------
    // Read
    // -------------------------------------------------------------------------

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        $page = request()->get('page', 1);

        return Cache::remember(
            self::CACHE_PREFIX . ".page.{$page}.{$perPage}",
            self::CACHE_TTL,
            fn() => Product::with(['category', 'primaryImage'])->latest()->paginate($perPage)
        );
    }

    public function findWithRelations(Product $product): Product
    {
        return Cache::remember(
            self::CACHE_PREFIX . ".{$product->id}",
            self::CACHE_TTL,
            fn() => $product->load(['category', 'images', 'inventory'])
        );
    }

    // -------------------------------------------------------------------------
    // Write
    // -------------------------------------------------------------------------

    public function store(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create($data);

            if (! empty($data['inventory'])) {
                $this->createInventory($product, $data['inventory']);
            }

            if (! empty($data['images'])) {
                $this->createImages($product, $data['images']);
            }

            $this->clearListCache();

            Log::info('Product created', ['product_id' => $product->id]);

            return $product->load(['category', 'images', 'inventory']);
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update($data);

            if (isset($data['inventory'])) {
                $product->inventory
                    ? $product->inventory->update($data['inventory'])
                    : $this->createInventory($product, $data['inventory']);
            }

            if (isset($data['images'])) {
                $product->images()->delete();
                $this->createImages($product, $data['images']);
            }

            $this->clearProductCache($product->id);

            Log::info('Product updated', ['product_id' => $product->id]);

            return $product->fresh(['category', 'images', 'inventory']);
        });
    }

    public function destroy(Product $product): void
    {
        DB::transaction(function () use ($product) {
            // Delete image files from disk
            $product->images->each(function (ProductImage $image) {
                Storage::disk('public')->delete($image->image_path);
            });

            $product->delete(); // soft delete; cascades handled by FK

            $this->clearProductCache($product->id);

            Log::info('Product deleted', ['product_id' => $product->id]);
        });
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function createInventory(Product $product, array $data): void
    {
        Inventory::create([
            'product_id'          => $product->id,
            'quantity'            => $data['quantity']            ?? 0,
            'reserved_quantity'   => $data['reserved_quantity']   ?? 0,
            'low_stock_threshold' => $data['low_stock_threshold'] ?? 10,
        ]);
    }

    private function createImages(Product $product, array $images): void
    {
        $product->images()->createMany(
            collect($images)->map(fn($img) => [
                'image_path' => $img['image_path'],
                'alt_text'   => $img['alt_text']   ?? null,
                'is_primary' => $img['is_primary']  ?? false,
                'sort_order' => $img['sort_order']  ?? 0,
            ])->toArray()
        );
    }

    private function clearProductCache(int $id): void
    {
        Cache::forget(self::CACHE_PREFIX . ".{$id}");
        $this->clearListCache();
    }

    private function clearListCache(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Cache::forget(self::CACHE_PREFIX . ".page.{$i}.15");
        }
    }
}
