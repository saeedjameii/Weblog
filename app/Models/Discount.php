<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Discount extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'discount_product');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'discount_category');
    }

    public function allowedSubTotal(Cart $cart): float
    {
        $this->loadMissing(['products:id', 'categories:id']);
        $cart->loadMissing(['items.price', 'items.product.categories:id']);

        $allowedProductIds = $this->products->pluck('id')->all();
        $allowedCategoryIds = $this->categories->pluck('id')->all();

        if(empty($allowedProductIds) && empty($allowedCategoryIds)){
            return (float) $cart->items->sum(
                fn ($item) => ($item->price?->final_price ?? 0) * $item->quantity
            );
        }

        return (float) $cart->items->sum(function ($item) use ($allowedProductIds, $allowedCategoryIds) {
            $product = $item->product;
            if (! $product) {
            return 0;
            }
            $matchesProduct = in_array($product->id, $allowedProductIds, true);
            $matchesCategory = $product->categories->pluck('id')->intersect($allowedCategoryIds)->isNotEmpty();

            if(! $matchesProduct && ! $matchesCategory){
                return 0;
            }

            return ($item->price?->final_price ?? 0) * $item->quantity;
        });
    }

    public function isValid(Cart $cart): void
    {
        $now = now();

        if(!$this->is_active){
            throw ValidationException::withMessages(['code' => 'این کد تخفیف فعال نیست.']); 
        }

        if($this->starts_at && $now->lt($this->starts_at)){
            throw ValidationException::withMessages(['code' => 'این کد تخفیف هنوز فعال نشده است.']); 
        }

        if($this->expires_at && $now->gt($this->expires_at)){
            throw ValidationException::withMessages(['code' => 'این کد تخفیف منقضی شده است.']); 
        }

        if($this->max_uses !== null && $this->used_count >= $this->max_uses){
            throw ValidationException::withMessages(['code' => 'این کد تخفیف به حداکثر تعداد استفاده رسیده است.']); 
        }

        $allowedSubTotal = $this->allowedSubTotal($cart);

        if($allowedSubTotal <= 0){
            throw ValidationException::withMessages(['code' => 'این کد تخفیف برای محصولات موجود در سبد خرید شما معتبر نیست.']); 
        }

        if($this->min_cart_amount !== null && $allowedSubTotal < $this->min_cart_amount){
            $minFormatted = number_format((float) $this->min_cart_amount);
            $needed = number_format((float) ($this->min_cart_amount - $allowedSubTotal));
            throw ValidationException::withMessages([
                'code' => "سبد خرید شما باید حداقل {$minFormatted} تومان باشد. برای استفاده از این کد تخفیف باید مبلغ {$needed} تومان به سبد خرید خود اضافه کنید."
            ]);
        }
    }

    public function calculateDiscount(Cart $cart): float
    {
        try{
            $this->isValid($cart);
        }catch(ValidationException){
            return 0;
        }

        $allowedSubTotal = $this->allowedSubTotal($cart);

        $amount = $this->type === 'percentage' ? ($allowedSubTotal * ($this->value / 100)) : $this->value;

        if($this->max_discount_amount !== null){
            $amount = min($amount, $this->max_discount_amount);
        }

        return min($amount, $allowedSubTotal);
    }
}
