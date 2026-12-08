<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Price;
use Illuminate\Support\Facades\DB;

class OrderService{
    public function updateStatus(array $data, Order $order){
        DB::transaction(function () use ($data, $order) {
            $order = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $order->status;
            
            if ($oldStatus !== 'cancelled' && $data['status'] === 'cancelled'){
                foreach($order->items as $item){
                    if($item->price_id){
                        Price::where('id', $item->price_id)->increment('inventory', $item->quantity);
                    }  
                }       
            }

            if($oldStatus === 'cancelled' && $data['status'] !== 'cancelled'){
                foreach($order->items as $item){
                    $affected = Price::where('id', $item->price_id)->where('inventory', '>=', $item->quantity)->decrement('inventory', $item->quantity);

                    if(! $affected){
                        throw new \Exception("امکان فعال‌سازی مجدد وجود ندارد؛ موجودی انبار برای کالای «{$item->product_name}» کافی نیست.");
                    }
                }
            }

            $order->update([
                'status' => $data['status'],
                'payment_status' => $data['payment_status'],
            ]);
        });
    }
}