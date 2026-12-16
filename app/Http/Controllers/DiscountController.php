<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DiscountController extends Controller
{
    public function getCart(){
        $sessionId = session()->getId();

        if(auth('api')->check()){
            $userId = auth('api')->id();

            $userCart = Cart::firstOrCreate(['user_id' => $userId]);

            $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();

            if($guestCart && $guestCart->id !== $userCart->id){
                foreach($guestCart->items as $guestItem){
                    $existingItem = $userCart->items()->where('price_id', $guestItem->price_id)->first();

                    if($existingItem){
                        $existingItem->increment('quantity', $guestItem->quantity);
                        $guestItem->delete();
                    } else{
                        $guestItem->update(['cart_id' => $userCart->id]);
                    }
                }

                $guestCart->delete();

            }

            return $userCart;
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }


    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $discount = Discount::where('code', strtoupper(trim($request->code)))->first();

        if(!$discount){
            throw ValidationException::withMessages([
                'code' => 'این کد تخفیف وجود ندارد.',
            ]);
        }

            $cart = $this->getCart()->load('items.price');
            if($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'code' => 'سبد خرید شما خالی است.'
                ]);
            }

        $subtotal = $cart->items->sum(fn ($item) => ($item->price?->final_price ?? 0) * $item->quantity);

        $discount->isValid($subtotal);

        $cart->update([
            'discount_id' => $discount->id,
        ]);

        return back()->with('success', 'کد تخفیف اعمال گردید.');
    }

    public function remove(Request $request)
    {
        $cart = $this->getCart();
        $cart->update([
            'discount_id' => null,
        ]);

        return back()->with('success', 'کد تخفیف از سبد خرید شما حذف شد');
    }
}
