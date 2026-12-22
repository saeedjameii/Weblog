<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'unit' => $data['unit'],
                'weight' => $data['weight'],
                'slug' => Product::generateSlug($data['name']),
            ]);

            $product->categories()->sync($data['categories']);
            $this->syncPrices($product, $data['prices']);
            $this->syncImages($product, $data['images'] ?? []);

            return $product;
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update([
                'name' => $data['name'],
                'description' => $data['description'],
                'unit' => $data['unit'],
                'weight' => $data['weight'],
            ]);

            $product->categories()->sync($data['categories']);

            if (!empty($data['prices'])) {
                $this->syncPrices($product, $data['prices']);
            }

            if(!empty($data['images'])){
                foreach ($product->images as $image){
                    Storage::disk('public')->delete($image->path);
                }
                $product->images()->delete();
                $this->syncImages($product, $data['images']);
            }
            return $product;
        });
    }

    private function syncImages(Product $product, array $images): void
    {
        foreach ($images as $image) {
            $path = $image->store('products', 'public');
            $product->images()->create(['path' => $path]);
        }
    }

    private function syncPrices(Product $product, array $prices): void
    {
        $existingPrices = $product->prices()->with('attributeValues:id')->get()->keyBy(function ($price) {
            return $price->attributeValues->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->implode(',');
        });

        $keptIds = [];

        foreach ($prices as $priceData) {
            $attributeValueIds = collect($priceData['attribute_values'] ?? [])->filter(fn ($id) => !empty($id))->map(fn ($id) => (int) $id)->sort()->values();

            $signature = $attributeValueIds->implode(',');
            $existingPrice = $existingPrices->get($signature);

            if ($existingPrice) {
                $existingPrice->update([
                    'price' => $priceData['price'],
                    'discount' => $priceData['discount'] ?? null,
                    'inventory' => $priceData['inventory'],
                ]);
                $keptIds[] = $existingPrice->id;
            } else {
                $price = $product->prices()->create([
                    'price' => $priceData['price'],
                    'discount' => $priceData['discount'] ?? null,
                    'inventory' => $priceData['inventory'],
                ]);
                $price->attributeValues()->sync($attributeValueIds->all());
                $keptIds[] = $price->id;
            }
        }

        $product->prices()->whereNotIn('id', $keptIds)->delete();
    }
}
