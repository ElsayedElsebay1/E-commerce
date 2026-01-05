<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Validate;

class CategoryController extends Controller
{
    public function index(){
        $categories= Category::paginate(10);
        return view('admin.categories.index',compact('categories'));

    }
    public function create(){
        
        return view('admin.categories.create');

    }
    public function edit($id){
         $category= Category::find($id);
        return view('admin.categories.edit',compact('category'));

    }
    public function store(Request $request){
       $request->validate(['name'=>'required|unique:categories']);
       Category::create($request->all());
       return Redirect()->route('category')->with('success','Category Created successfully');

    }

    public function update(Request $request,$id){
        
        $category= Category::find($id);
        $request->validate(['name'=>'required|unique:categories,name,'.$category->id]);
       $category->name=$request->name;
       $category->save();
       return Redirect()->route('category')->with('success','Category Updateed successfully');

    }
    public function delete($id)
    {
       $category= Category::find($id);
       $category->delete();
       return Redirect()->route('category')->with('success','Category deleted successfully');
    }
}