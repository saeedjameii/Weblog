<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiscountRequest;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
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

        $discount->isValid($cart);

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

    public function index(){
        $discounts = Discount::with(['products', 'categories'])->latest()->paginate(10)->withQueryString();
        return view('panel.discounts.index', compact('discounts'));
    }

    public function create(Request $request){
        $query = Product::where('status', 'available')->with(['categories:id,name'])->select('id', 'name')->latest();

        if($request->filled('search')){
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });        
        }

        if($request->filled('category_id')){
            $query->whereHas('categories', function ($q) use ($request){
                $q->where('categories.id', $request->category_id)->where('categories.type', 'product');
            });
        }

        $products = $query->get();
        $categories = Category::forSelection('product');

        // we need to pass the $products and $categories variables to the view for limiting the products and categories displayed in the discount creation form
        return view('panel.discounts.create', compact('products', 'categories'));
    }

    public function store(DiscountRequest $request){
        $data = Arr::except($request->validated(), ['product_ids', 'category_ids']);
        $data['code'] = strtoupper(trim($data['code']));

        $discount = Discount::create($data);
        $discount->products()->sync($request->input('product_ids', []));
        $discount->categories()->sync($request->input('category_ids', []));

        return redirect()->route('panel.discounts.index')->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(Request $request, Discount $discount){
        $discount->load(['products', 'categories']);
        $query = Product::where('status', 'available')->with(['categories:id,name'])->select('id', 'name')->latest();

        if($request->filled('search')){
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });        
        }

        if($request->filled('category_id')){
            $query->whereHas('categories', function ($q) use ($request){
                $q->where('categories.id', $request->category_id)->where('categories.type', 'product');
            });
        }

        $products = $query->get();
        $categories = Category::forSelection('product');

        return view('panel.discounts.edit', compact('discount', 'products', 'categories'));
    }

    public function update(DiscountRequest $request, Discount $discount){
        $data = Arr::except($request->validated(), ['product_ids', 'category_ids']);
        $data['code'] = strtoupper(trim($data['code']));

        $discount->update($data);
        $discount->products()->sync($request->input('product_ids', []));
        $discount->categories()->sync($request->input('category_ids', []));

        return redirect()->route('panel.discounts.index')->with('success', 'کد تخفیف با موفقیت به روزرسانی شد.');
    }

    public function destroy(Discount $discount){
        $discount->delete();
        return redirect()->route('panel.discounts.index')->with('success', 'کد تخفیف با موفقیت حذف شد.');
    }

    public function changeStatus(Discount $discount){
        $discount->is_active = $discount->is_active === true ? false : true;
        $discount->save();

        return redirect()->route('panel.discounts.index')->with('success', 'وضعیت کد تخفیف با موفقیت تغییر یافت.');
    }

}
