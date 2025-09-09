<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\AdminHomeController;

use App\Http\Controllers\admin\CategoryController;
//use App\Http\Controllers\admin\SubCategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes();




Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/shop', [HomeController::class, 'shop'])->name('home.shop');
Route::match(['get','post'],'/filter',[HomeController::class, 'productFilter'])->name('shop.filter');
//Route::get('/product-lists',[HomeController::class, 'productLists'])->name('shop.product-lists');
Route::get('/shop/tag/{slug}', [HomeController::class, 'getProductsByTag'])->name('shop.products_by_tag');

Route::get('/shop/search', [HomeController::class, 'search'])->name('home.search');

Route::get('/blog', [HomeController::class, 'blog'])->name('home.blog');
Route::get('/blog-details/{post}', [HomeController::class, 'blog_details'])->name('home.blog_details');
Route::get('/blog/search', [HomeController::class, 'blog_search'])->name('home.blog_search');

Route::get('/faq', [HomeController::class, 'faq'])->name('home.faq');

Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');

Route::get('/register', [HomeController::class, 'register'])->name('home.register');
Route::post('/register_submit', [AuthController::class, 'registerSubmit'])->name('auth.registerSubmit');
Route::get('/login', [HomeController::class, 'login'])->name('home.login');
Route::post('/login_submit', [AuthController::class, 'loginSubmit'])->name('auth.loginSubmit');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/addtocart', [CartController::class, 'addToCart'])->name('cart.addToCart');
Route::post('/updatecart', [CartController::class, 'updateCart'])->name('cart.updateCart');
Route::post('/removeproduct', [CartController::class, 'removeProduct'])->name('cart.removeProduct');

Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.check_out');
Route::post('/checkout_submit', [CartController::class, 'checkoutSubmit'])->name('cart.checkoutSubmit');
Route::get('/thankyou', [CartController::class, 'thankyou'])->name('cart.thankyou');

Route::get('/profile', [HomeController::class, 'profile'])->name('home.profile');

Route::get('/logout', [AuthController::class, 'logout'])->name('home.logout');

//Route::get('/admin/login/', [App\Http\Controllers\admin\AdminLoginController::class, 'index'])->name('admin.login');



Route::group(['prefix'=>'admin'], function(){

	Route::group(['middleware'=>'admin.guest'], function(){
		
		Route::get('/login', [AdminLoginController::class, 'index'])->name('admin.login');

		Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
	});

	Route::group(['middleware'=>'admin.auth'], function(){
		
		Route::get('/dashboard', [AdminHomeController::class, 'index'])->name('admin.dashboard');
		Route::get('/logout',    [AdminHomeController::class, 'logout'])->name('admin.logout');

		Route::resource('categories',    'App\Http\Controllers\Admin\CategoryController');
		Route::resource('subcategories', 'App\Http\Controllers\Admin\SubCategoryController');
		Route::resource('tags',    		 'App\Http\Controllers\Admin\TagController');
		Route::resource('brands',    	 'App\Http\Controllers\Admin\BrandController');
		Route::resource('products', 	 'App\Http\Controllers\Admin\ProductController');
		Route::resource('couponcodes', 	 'App\Http\Controllers\Admin\CouponCodeController');
		Route::resource('orders', 	 	 'App\Http\Controllers\Admin\OrderController');
	    Route::resource('users', 	 	 'App\Http\Controllers\Admin\UserController');
	    Route::resource('settings',      'App\Http\Controllers\Admin\SettingController');

	}); 


});