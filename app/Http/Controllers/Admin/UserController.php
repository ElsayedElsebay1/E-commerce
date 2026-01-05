<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    
      public function index(){
        $users= User::paginate(10);
        return view('admin.users.index',compact('users'));

    }
    public function create(){

        return view('admin.users.create');

    }
    public function store(Request $request){
      $validate= $request->validate([
        'name'=>'required|unique:users',
        'email'=>'required|email',
        'password'=>'required|string',
        'role'=>'required|in:customer,admin',
        'image'=>'required|image|mimes:jpg,png,jpeg',

       ]);
        $validated['password']=Hash::make($validate['password']);
       if($request->hasFile('image')){
        $validate['image'] =$request->file('image')->store('Users','public');
       }
       User::create($validate);
       return Redirect()->route('user')->with('success','User Created');
    }
    public function edit($id){
         $user= User::find($id);        
        return view('admin.users.edit',compact('user'));

    }
    
    public function update(Request $request,$id){
        $user= User::find($id);
       $request->validate([
        'name'=>'required|unique:Users,name,'.$user->id,
        'email'=>'required|email',
        'password'=>'required|string',
        'role'=>'required|in:customer,admin',
        'image'=>'nullable|image|mimes:jpg,png,jpeg',
       ]);
       $data= $request->only(['name','email',  'password', 'role']);

       if($request->hasfile('image')){
            if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
          }
         $data['image']=$request->file('image')->store('Users','public');
       }
       $user->update( $data);
       return Redirect()->route('user')->with('success','User Updateed successfully');

    }
    public function delete($id)
    {
       $user= User::find($id);
       $user->delete();
       return Redirect()->route('user')->with('success','User deleted successfully');
    }
}
