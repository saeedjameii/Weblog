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

    public function isValid(float $cartSubtotal): void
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

        if($this->min_cart_amount !== null && $cartSubtotal < $this->min_cart_amount){
            $minFormatted = number_format((float) $this->min_cart_amount);
            $needed = number_format((float) ($this->min_cart_amount - $cartSubtotal));
            throw ValidationException::withMessages([
                'code' => "سبد خرید شما باید حداقل {$minFormatted} تومان باشد. برای استفاده از این کد تخفیف باید مبلغ {$needed} تومان به سبد خرید خود اضافه کنید."
            ]);
        }
    }

    public function calculateDiscount(float $cartSubtotal): float
    {
        try{
            $this->isValid($cartSubtotal);
        }catch(ValidationException){
            return 0;
        }

        $amount = $this->type === 'percentage' ? ($cartSubtotal * ($this->value / 100)) : $this->value;

        if($this->max_discount_amount !== null){
            $amount = min($amount, $this->max_discount_amount);
        }

        return min($amount, $cartSubtotal);
    }
}
