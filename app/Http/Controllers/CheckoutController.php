<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\CheckoutService;


class CheckoutController extends Controller
{
    public function __construct(
        private CheckoutService $checkoutService
    ){}

    public function index(){
        $user = auth('api')->user();

        if(! $user){
            return redirect()->route('login')->withErrors([
                'email' => 'برای تشکیل فرآیند خرید، لطفا ابتدا وارد حساب کاربری خود شوید.'
            ]);
        }

        $cart = Cart::where('user_id', $user->id)->with(['items.product', 'items.price.attributeValues.attribute', 'discount'])->first();

        if(!$cart || $cart->items->isEmpty()){
            return redirect()->route('cart.index')->withErrors(['cart' => 'سبد خرید شما خالی است! لطفاً ابتدا کالایی را انتخاب کنید.']);
        }

        foreach($cart->items as $item){
            if (! $item->price || ! $item->product) {
                return redirect()->route('cart.index')->withErrors([
                    'cart' => "یکی از کالاهای سبد خرید شما دیگر در دسترس نیست یا تنوع آن نامعتبر شده است. لطفاً سبد خرید خود را بررسی کنید."
                ]);
            }

            if($item->quantity > $item->price->inventory){
                return redirect()->route('cart.index')->withErrors([
                    'cart' => "موجودی کالای «{$item->product->name}» در انبار تغییر کرده است (حداکثر موجودی فعلی: {$item->price->inventory} عدد)."
                ]);
            }
        }

        $subTotal = $cart->items->sum(function ($item) {
            return ($item->price?->final_price ?? 0) * $item->quantity;
        });

        $discountAmount = $cart->discount ? $cart->discount->calculateDiscount($subTotal) : 0;
        $shippingCost = $subTotal >= 10000000 ? 0 : 150000;
        $totalAmount = max(0, ($subTotal - $discountAmount) + $shippingCost);

        return view('checkout.index', compact('cart', 'user', 'subTotal', 'discountAmount', 'shippingCost', 'totalAmount'));
    }

    public function process(CheckoutRequest $request)
    {
        $user = auth('api')->user();

        $cart = Cart::where('user_id', $user->id)
            ->with(['items.product', 'items.price.attributeValues.attribute'])
            ->first();
            
        try {

            $order = $this->checkoutService->create($request->validated(), $user, $cart);
            return redirect()->route('checkout.success', $order->tracking_code)->with('success', 'سفارش شما با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            return redirect()->route('cart.index')->withErrors([
                'cart' => $e->getMessage()
            ]);
        }
    }

    public function success($trackingCode)
    {
        $user = auth('api')->user();

        $order = Order::where('tracking_code', $trackingCode)->where('user_id', $user->id)->with(['items.product', 'items.price'])->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}