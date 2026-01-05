<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\OrderController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::view('/home','admin.home');

    ////////////////////// categoy //////////////////
    Route::controller(CategoryController::class)->group( function(){
        Route::get('category','index')->name('category');
        Route::get('editCategory/{id}','edit')->name('edit-category');
        Route::get('deleteCategory/{id}','delete')->name('delete-category');
        Route::get('/category-create','create') ->name('create-category');
        Route::post('/category-create','store') ->name('store-category');
        Route::post('updateCategory/{id}','update') ->name('update-category');
    });

     ////////////////////// Product //////////////////
    Route::controller(ProductController::class)->group( function(){
        Route::get('product','index')->name('product');
        Route::get('product-create','create') ->name('create-product');
        Route::post('product','store') ->name('store-product');
        Route::get('editProduct/{id}','edit')->name('edit-product');
        Route::get('deleteProduct/{id}','delete')->name('delete-product');
        Route::post('updateProducty/{id}','update') ->name('update-product');
        ////////////////////// front //////////////////
        Route::get('phones','phones')->name('phones');
        Route::get('SmartWatches','SmartWatches')->name('SmartWatches');
        Route::get('Laptops','Laptops')->name('Laptops');
        Route::get('AirPods','AirPods')->name('AirPods');

    });
 
     ////////////////////// User//////////////////
    Route::controller(UserController::class)->group( function(){
        Route::get('user', 'index')->name('user');
        Route::get('user-create','create') ->name('create-user');
        Route::post('user','store') ->name('store-user');
        Route::get('editUser/{id}','edit')->name('edit-user');
        Route::get('deleteUser/{id}','delete')->name('delete-user');
        Route::post('updateUser/{id}','update') ->name('update-user');
    });
    
     ////////////////////// Customer//////////////////
    Route::controller(CartController::class)->group( function(){
      Route::post('cart/increase/{id}', 'increase')->name('cart.increase');
      Route::post('cart/decrease/{id}', 'decrease')->name('cart.decrease');
      Route::post('addcart/{id}','addtocart') ->name('addcart');
      Route::get('deleteUser/{id}','delete')->name('delete-user');
      Route::post('updateUser/{id}','update') ->name('update-user');
    });

         //////////////////////order//////////////////
    Route::controller(OrderController::class)->group( function(){
        Route::get('orders', 'index')->name('order');
        Route::post('createOrder','createOrder') ->name('createOrder');
        Route::get('deleteOrder/{id}','delete')->name('delete-order');
    });


   Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
   Volt::route('settings/password', 'settings.password')->name('password.edit');
   Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

   Volt::route('settings/two-factor', 'settings.two-factor')
    ->middleware(
              when( Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                    value: ['password.confirm'],
                    default: [], )
    ) ->name('two-factor.show');
});

Route::get('/userhome',[HomeController::class,'index'])->name('userHome');
   
require __DIR__.'/auth.php';
