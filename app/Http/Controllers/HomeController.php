<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Post;
use App\Models\PostCategory;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the Homepage.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('website.home');
    }

    /**
     * Display Register Page.
     */
    public function register()
    {
        return view('website.register');
    }

    /**
     * Display Login Page.
     */
    public function login()
    {
        return view('website.login');
    }

    /**
     * Display Products Listing.
     */
    public function shop(Request $request)
    {
        $products   = Product::query();
      /*$categories = Category::where('is_active',1)->get();
        $brands     = Brand::where('is_active',1)->get();
        $tags       = Tag::where('is_active',1)->get();
        $categoriesArray = [];
        $brandsArray = [];*/

        if(!empty($request->get('categories'))){
            
            $categoriesArray = explode(',',$request->get('categories'));
            
            $products = $products->whereIn('category_id', $categoriesArray);
        }

        if(!empty($request->get('brands'))){

            $brandsArray = explode(',',$request->get('brands'));

            $products = $products->whereIn('brand_id', $brandsArray);
        }

        if(!empty($request->get('minprice')) && !empty($request->get('maxprice'))){

            $products->whereBetween('price', [$request->get('minprice'), $request->get('maxprice')]);
        }

        if(!empty($request->get('sortBy'))){

            if($request->get('sortBy')=='title'){
                $products=$products->where('is_active','1')->orderBy('name','ASC');
            }

            if($request->get('sortBy')=='price'){
                $products=$products->orderBy('price','ASC');
            }
        }

        if(!empty($request->get('color'))){

            $color    = $request->get('color');

            $products = $products->where('color', $color);
        }

        if(!empty($request->get('size'))){

            $size     = $request->get('size');

            $products = $products->where('size', $size);
        }

        if(!empty($request->get('show'))){

            $products = $products->where('is_active', '1')->paginate($request->get('show'));
        
        } else {
        
            $products = $products->where('is_active', '1')->paginate(6);
        }

        return view('website.shop', compact('products'));
    }

    /**
     * Search Products.
     */
    public function search(Request $request){

        $query = $request->get('query');

        $products = Product::where('name', 'like', "%{$query}%")
                    ->orWhere('slug', 'like', "%{$query}%")
                    ->where('is_active',1)
                    ->with('category', 'tags')    
                    ->paginate(6)->withQueryString();

        return view('website.shop', compact('query','products'));
    }

    /**
     * Show Products By Tag.
     */
    public function getProductsByTag($slug, Request $request){
        
        $products   = Product::query();
        $categories = Category::where('is_active',1)->get();
        $brands     = Brand::where('is_active',1)->get();
        $tags       = Tag::where('is_active',1)->get();
        $categoriesArray = [];
        $brandsArray = [];

        $tag = Tag::whereSlug($slug)->first();
        
        if($tag){

            $products = $tag->products();  

            if(!empty($request->get('categories'))){
                $categoriesArray = explode(',',$request->get('categories'));
                $products = $products->whereIn('products.category_id', $categoriesArray);
            }

            if(!empty($request->get('brands'))){
                $brandsArray = explode(',',$request->get('brands'));
                $products = $products->whereIn('products.brand_id', $brandsArray);
            }

            if(!empty($request->get('minprice')) && !empty($request->get('maxprice'))){
                $products->whereBetween('products.price', [$request->get('minprice'), $request->get('maxprice')]);
            }

            if(!empty($request->get('sortBy'))){

                if($request->get('sortBy')=='title'){
                    $products=$products->where('products.is_active','1')->orderBy('name','ASC');
                }

                if($request->get('sortBy')=='price'){
                    $products=$products->orderBy('products.price','ASC');
                }
            }

            if(!empty($request->get('color'))){

                $color    = $request->get('color');

                $products = $products->where('products.color', $color);
            }

            if(!empty($request->get('size'))){

                $size     = $request->get('size');

                $products = $products->where('products.size', $size);
            }

            if(!empty($request->get('show'))){

                $products = $products->where('products.is_active', '1')->paginate($request->get('show'));
            
            } else {
            
                $products = $products->where('products.is_active', '1')->paginate(6);
            }

            return view('website.shop', compact('categories','products','brands','tags','categoriesArray','brandsArray','tag','products')); 
        
        } else {
            dd('No data found');
        }
    }

  
    /**
     * Display Blog Posts Listing.
     */
    public function blog(Request $request){

        $post_categories = PostCategory::where('is_active', 1)->get();

        $posts = Post::query();
        if(!empty($request->get('category'))){
            $posts = $posts->where('post_category_id', $request->get('category'));
        }
        $posts = $posts->with('post_category')->where('is_published', 1)->paginate(6)->withQueryString();

        $recent_posts = Post::with('post_category')->where('is_published', 1)->orderBy('created_at','DESC')->paginate(5);

        return view('website.blog', compact('post_categories','posts','recent_posts'));
    }

    /**
     * Display Blog Post Details.
     */
    public function blog_details(Post $post){

        $post = $post->with('post_category')->first();

        //$post = Post::where('id', $id)->get();

        return view('website.blog_details', compact('post'));
    }

    /**
     * Search Blog Posts.
     */
    public function blog_search(Request $request){

        $post_categories = PostCategory::where('is_active', 1)->get();

        $query = $request->get('query');

        $posts = Post::where('title', 'like', "%{$query}%")
                    ->orWhere('slug', 'like', "%{$query}%")
                    ->where('is_published',1)
                    ->with('post_category')    
                    ->paginate(6)->withQueryString();

        $recent_posts = Post::with('post_category')->where('is_published', 1)->orderBy('created_at','DESC')->paginate(5);

        return view('website.blog', compact('post_categories','query','posts','recent_posts'));
    }

    /**
     * Display Faq Page.
     */
    public function faq(){
        return view('website.faq');
    }

    /**
     * Display Contact Page.
     */
    public function contact(){
        return view('website.contact');
    }


    /**
     * Display Profile Page.
     */
    public function profile(){
        return "profile-page";
    }

    /**
     * Display Shopping Cart.
     */
    public function shopping_cart(){
        return view('website.shopping_cart');
    }

}