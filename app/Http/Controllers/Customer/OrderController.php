<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class OrderController extends Controller
{
    public function index(){
        $orders=Order::with('items.product','user')->get();
        return view('admin.orders.index',compact('orders'));
    }
    public function createOrder(){
      $user = auth()->user();

if (!$user) {
    // مفيش يوزر مسجل دخول
    return redirect()->route('login'); 
}

$cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();
      try{
          DB::beginTransaction();
          $total=0;
         
          if($cart){
              $total=$cart->items->sum(function($item){
                  return $item->price * $item->qunatity;
              });
            
          }
          $order =Order::create([
              'user_id'=>auth()->user()->id,
              'total'=>$total
          ]);
       
          foreach($cart->items as $item){
           //////////////////////// dd($item);
              $order->items()->create([
                  'product_id'=> $item->product->id,
                  'quantity'=>$item->qunatity,
                  'price'=>$item->product->price
              ]);
          }
        
           $cart->items()->delete();
     
          DB::commit();
          return redirect()->route('userHome');

        }
       catch(\Exception $e){
        
          DB::rollBack();
          dd($e->getMessage());
           return redirect()->route('product');
        }
    }
    public function delete($id)
    {
       $order= Order::find($id);
         // احذف العناصر المرتبطة
    $order->items()->delete();
       $order->delete();
       return Redirect()->route('order')->with('success','order deleted successfully');
    }
}
