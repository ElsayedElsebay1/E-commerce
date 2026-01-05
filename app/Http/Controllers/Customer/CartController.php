<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CartController extends Controller
{
    public function addtocart(Request $request,$id){
        $cart=Cart::firstOrCreate(['user_id'=>Auth::id()]);
        $product= Product::find($id);
        $item=$cart->items()->where('product_id',$product->id)->first();
        if($item){
            $item->update([
                'qunatity'=> $item->qunatity+=1,
                'price'=>$product->price
            ]);
        }
        else{
            $cart->items()->create([
                'product_id'=>$product->id,
                'price'=>$product->price,
                'qunatity'=> 1
            ]);
        }
        
        return Redirect()->route('userHome');

    }
   public function increase(Request $request, $id)
{
    // dd($id);
    $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
    $item = $cart->items()->where('product_id', $id)->first();
    

    if ($item) {
        $item->update([
            'qunatity' => $item->qunatity + 1,
            'price' => $item->product->price
        ]);
    }

    return redirect()->back();
}

    
    public function decrease(Request $request, $id)
{
    $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
    $item = $cart->items()->where('product_id', $id)->first();

    if ($item && $item->qunatity > 1) {
        $item->update([
            'qunatity' => $item->qunatity -=1,
            'price' => $item->product->price
        ]);
    } elseif ($item && $item->qunatity == 1) {
        // لو الكمية 1 يبقى نحذف المنتج من السلة
        $item->delete();
    }

    return redirect()->back();
}


}
