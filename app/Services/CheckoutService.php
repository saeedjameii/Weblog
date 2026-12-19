<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Price;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService{
    public function create(array $data, User $user, ?Cart $cart): Order
    {
        if (! $cart || $cart->items->isEmpty()) {
            throw new \Exception('سبد خرید شما خالی است.');
        }

        return DB::transaction(function () use ($data, $user, $cart) {
            $cartItems = $cart->items->sortBy('price_id');
            foreach ($cartItems as $item) {
                if (! $item->price || ! $item->product) {
                    throw new \Exception("کالای «" . ($item->product?->name ?? 'نامشخص') . "» دیگر در فروشگاه ارائه نمی‌شود یا تنوع آن نامعتبر است.");
                }

                $affected = Price::where('id', $item->price_id)
                    ->where('inventory', '>=', $item->quantity)
                    ->decrement('inventory', $item->quantity);

                if (! $affected) {
                    $currentStock = Price::where('id', $item->price_id)->value('inventory') ?? 0;
                    throw new \Exception("متاسفانه موجودی کالای «{$item->product->name}» در همین لحظه به پایان رسید یا کافی نیست (موجودی فعلی: {$currentStock} عدد).");
                }
            }
            
            $subTotal = $cart->items->sum(function ($item) {
                return ($item->price?->final_price ?? 0) * $item->quantity;
            });

            $shippingCost = $subTotal >= 10000000 ? 0 : 150000;
            $discountAmount = 0;
            $discountCode = null;
            $discount = null;
            if($cart->discount_id){
                $discount = Discount::where('id', $cart->discount_id)->lockForUpdate()->first();
            }

            if($discount){
                $discount->isValid($cart);
                $discountAmount = $discount->calculateDiscount($cart);
                $discountCode = $discount->code;
                $discount->increment('used_count');
                DB::table('discount_user')->upsert(
                    ['discount_id' => $discount->id, 'user_id' => $user->id, 'uses_count' => 1],
                    ['discount_id', 'user_id'],
                    ['uses_count' => DB::raw('uses_count + 1')]
                );
            }

            $cart->update(['discount_id' => null]);
            
            $totalAmount = max(0, ($subTotal - $discountAmount) + $shippingCost);

            $trackingCode = 'ORD-' . date('ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'user_id'         => $user->id,
                'tracking_code'   => $trackingCode,
                'status'          => 'pending',
                'payment_status'  => 'unpaid',
                'payment_method'  => 'online',
                'discount_code'   => $discountCode,
                'discount_amount' => $discountAmount,
                'total_amount'    => $totalAmount,
                'shipping_cost'   => $shippingCost,
                'recipient_name'  => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'province'        => $data['province'],
                'city'            => $data['city'],
                'address'         => $data['address'],
                'postal_code'     => $data['postal_code'],
                'note'            => $data['note'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $variantDetails = $item->price?->attributeValues ? $item->price->attributeValues->map(function ($val) {
                    return ($val->attribute?->name ?? 'ویژگی') . ': ' . $val->value;
                })->implode(' | ') : null;

                $unitPrice = $item->price?->final_price ?? 0;

                $order->items()->create([
                    'product_id'   => $item->product_id,
                    'price_id'     => $item->price_id,
                    'product_name' => $item->product->name,
                    'variant_name' => $variantDetails ?: null,
                    'unit_price'   => $unitPrice,
                    'quantity'     => $item->quantity,
                    'total_price'  => $unitPrice * $item->quantity,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

    }
}