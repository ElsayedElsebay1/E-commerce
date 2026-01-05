<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;

class ProductController extends Controller
{
      public function index(){
        $products= Product::with('category')-> paginate(10);
        return view('admin.products.index',compact('products'));

    }

    public function phones() {
    $allProducts = Product::all();
      $categories=Category::all();
    $phones = Product::where('category_id', 2)->get(); 
    // جلب الهواتف فقط
     $cart=Cart::with('items.product')->where('user_id',auth()->user()->id)->first();
        $total = 0; // default value
        if($cart){

            $total=$cart->items->sum(function($item){
                return $item->price * $item->qunatity;
            });
           
        }
    return view('customer.phones.index', compact('allProducts','categories','phones','cart','total'));
    }
    public function SmartWatches() {
    $allProducts = Product::all();
      $categories=Category::all();
    $phones = Product::where('category_id', 3)->get(); 
    // جلب الهواتف فقط
     $cart=Cart::with('items.product')->where('user_id',auth()->user()->id)->first();
        $total = 0; // default value
        if($cart){

            $total=$cart->items->sum(function($item){
                return $item->price * $item->qunatity;
            });
           
        }
    return view('customer.phones.index', compact('allProducts','categories','phones','cart','total'));
    }

    public function Laptops() {
    $allProducts = Product::all();
      $categories=Category::all();
    $phones = Product::where('category_id', 4)->get(); 
    // جلب الهواتف فقط
     $cart=Cart::with('items.product')->where('user_id',auth()->user()->id)->first();
        $total = 0; // default value
        if($cart){

            $total=$cart->items->sum(function($item){
                return $item->price * $item->qunatity;
            });
           
        }
    return view('customer.phones.index', compact('allProducts','categories','phones','cart','total'));
    }
    public function AirPods() {
    $allProducts = Product::all();
      $categories=Category::all();
    $phones = Product::where('category_id', 5)->get(); 
    // جلب الهواتف فقط
     $cart=Cart::with('items.product')->where('user_id',auth()->user()->id)->first();
        $total = 0; // default value
        if($cart){

            $total=$cart->items->sum(function($item){
                return $item->price * $item->qunatity;
            });
           
        }
    return view('customer.phones.index', compact('allProducts','categories','phones','cart','total'));
    }
    public function create(){

        $categories= Category::all();
        return view('admin.products.create',compact('categories'));

    }
    public function store(Request $request){
      $validate= $request->validate([
        'name'=>'required|unique:products',
        'description'=>'required|string',
        'price'=>'required|numeric',
        'image'=>'required|image|mimes:jpg,png,jpeg',
        'quantity'=>'required|integer',
        'category_id'=>'required|exists:categories,id',
       ]);
       if($request->hasFile('image')){
        $validate['image'] =$request->file('image')->store('products','public');
       }
       Product::create($validate);
       return Redirect()->route('product')->with('success','product Created');
    }
    public function edit($id){
         $product= Product::find($id);        
        $categories= Category::all();
        return view('admin.products.edit',compact('product','categories'));

    }
    
    public function update(Request $request,$id){
        $product= Product::find($id);
       $request->validate([
        'name'=>'required|unique:products,name,'.$product->id,
        'description'=>'required|string',
        'price'=>'required|numeric',
        'image'=>'nullable|image|mimes:jpg,png,jpeg',
        'quantity'=>'required|integer',
        'category_id'=>'required|exists:categories,id',
       ]);
       $data= $request->only(['name','description', 'price','quantity', 'category_id']);

       if($request->hasfile('image')){
            if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
          }
         $data['image']=$request->file('image')->store('products','public');
       }
       $product->update( $data);
       return Redirect()->route('product')->with('success','product Updateed successfully');

    }
    public function delete($id)
    {
       $product= Product::find($id);
       $product->delete();
       return Redirect()->route('product')->with('success','Product deleted successfully');
    }
}
