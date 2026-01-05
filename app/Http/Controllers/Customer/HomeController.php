<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Can;

class HomeController extends Controller
{
    public function index(Request $request){
        $query= Product::query();
        if($request->filled('Productname')){
            $query->where('name','like','%'.$request->Productname.'%');
        }
        if($request->filled('category_id')){
            $query->where('category_id',$request->category_id);
        }
        $products=$query->get();
        $categories=Category::all();
        $cart=Cart::with('items.product')->where('user_id',auth()->user()->id)->first();
        $total = 0; // default value
        if($cart){

            $total=$cart->items->sum(function($item){
                return $item->price * $item->qunatity;
            });
           
        }
    
      
        $categories=Category::all();
        return view('customer.index',compact('products','categories','cart','total'));
    }
}
