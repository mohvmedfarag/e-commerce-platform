<?php

namespace App\Services\Dashboard;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function createSimpleProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            $hasDiscount = (bool) ($data['has_discount'] ?? false);

            $product = Product::create([
                'name' => $data['name'],
                'desc' => $data['desc'] ?? null,
                'small_desc' => $data['small_desc'] ?? null,

                'price' => $data['price'],
                'quantity' => $data['quantity'],
                'manage_stock' => $data['manage_stock'] ?? true,

                'has_discount' => $hasDiscount,

                'discount' => $hasDiscount
                    ? ($data['discount'] ?: null)
                    : null,

                'start_discount' => $hasDiscount
                    ? ($data['start_discount'] ?: null)
                    : null,

                'end_discount' => $hasDiscount
                    ? ($data['end_discount'] ?: null)
                    : null,

                'has_variants' => false,

                'category_id' => $data['category_id'],
                'brand_id' => $data['brand_id'],

                'available_in_stock' => ($data['quantity'] ?? 0) > 0,

                'status' => $data['status'] ?? true,

                'views' => 0,
            ]);

            $this->storeProductImages($product, $data['images'] ?? []);

            return $product;
        });
    }

    public function createVariantProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $variants = $data['variants'];
            $quantity = collect($variants)->sum(fn (array $variant): int => (int) $variant['stock']);

            $product = Product::create([
                'name' => $data['name'],
                'desc' => $data['desc'] ?? '',
                'small_desc' => $data['small_desc'] ?? '',
                'price' => collect($variants)->min('price'),
                'quantity' => $quantity,
                'manage_stock' => true,
                'has_discount' => (bool) ($data['has_discount'] ?? false),
                'discount' => ($data['has_discount'] ?? false) ? ($data['discount'] ?: null) : null,
                'start_discount' => ($data['has_discount'] ?? false) ? ($data['start_discount'] ?: null) : null,
                'end_discount' => ($data['has_discount'] ?? false) ? ($data['end_discount'] ?: null) : null,
                'has_variants' => true,
                'category_id' => $data['category_id'],
                'brand_id' => $data['brand_id'],
                'available_in_stock' => $quantity > 0,
                'status' => $data['status'] ?? true,
                'views' => 0,
            ]);

            foreach ($variants as $variantData) {
                $variant = $product->variants()->create([
                    'price' => $variantData['price'],
                    'stock' => $variantData['stock'],
                ]);

                $variant->attributeValues()->attach(
                    collect($variantData['attributes'])->pluck('attribute_value_id')->all()
                );
            }

            $this->storeProductImages($product, $data['images'] ?? []);

            return $product;
        });
    }

    private function storeProductImages(Product $product, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('products', 'public');

            $product->images()->create([
                'file_name' => $path,
                'file_size' => $image->getSize(),
                'file_type' => $image->getMimeType(),
            ]);
        }
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update([
                'name' => $data['name'],
                'desc' => $data['desc'] ?? null,
                'small_desc' => $data['small_desc'] ?? null,
                'category_id' => $data['category_id'],
                'brand_id' => $data['brand_id'],
                'has_discount' => (bool) ($data['has_discount'] ?? false),
                'discount' => ($data['has_discount'] ?? false) ? ($data['discount'] ?: null) : null,
                'start_discount' => ($data['has_discount'] ?? false) ? ($data['start_discount'] ?: null) : null,
                'end_discount' => ($data['has_discount'] ?? false) ? ($data['end_discount'] ?: null) : null,
            ]);

            if ($product->has_variants) {
                foreach ($data['variants'] ?? [] as $variantData) {
                    $variant = $product->variants()->findOrFail($variantData['id']);
                    $variant->update([
                        'price' => $variantData['price'],
                        'stock' => $variantData['stock'],
                    ]);
                }

                $quantity = (int) $product->variants()->sum('stock');
                $product->update([
                    'price' => $product->variants()->min('price'),
                    'quantity' => $quantity,
                    'available_in_stock' => $quantity > 0,
                ]);
            } else {
                $product->update([
                    'price' => $data['price'],
                    'quantity' => $data['quantity'],
                    'manage_stock' => $data['manage_stock'] ?? true,
                    'available_in_stock' => (int) $data['quantity'] > 0,
                ]);
            }

            $this->storeProductImages($product, $data['images'] ?? []);

            return $product->fresh();
        });
    }

    public function deleteProduct(Product $product): void
    {
        DB::transaction(function () use ($product) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->file_name);
            }

            $product->delete();
        });
    }

    public function toggleProductStatus(Product $product): Product
    {
        return DB::transaction(function () use ($product) {
            $product->update(['status' => ! $product->status]);

            return $product->fresh();
        });
    }
}
