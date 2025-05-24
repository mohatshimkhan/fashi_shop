<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;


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
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('website.home');
    }


    public function register()
    {
        return view('website.register');
    }


    public function login()
    {
        return view('website.login');
    }


    public function shop()
    {
        $products = Product::query();

        if(!empty($_GET['category'])){
 
            $catSlug = explode(',',$_GET['category']);

            $catIds = Category::select('id')->whereIn('slug', $catSlug)->pluck('id')->toArray();

            $products = $products->where('category_id', $catIds);
        }

        if(!empty($_GET['brand'])){

            $brandSlug = explode(',',$_GET['brand']);

            $brandIds = Brand::select('id')->whereIn('slug', $brandSlug)->pluck('id')->toArray();

            $products = $products->where('brand_id', $brandIds);
        }

        if(!empty($_GET['price'])){

            $price = explode('-',$_GET['price']);

            $products->whereBetween('price',$price);
        }

        if(!empty($_GET['sortBy'])){

            if($_GET['sortBy']=='title'){
                $products=$products->where('is_active','1')->orderBy('name','ASC');
            }

            if($_GET['sortBy']=='price'){
                $products=$products->orderBy('price','ASC');
            }
        }

        if(!empty($_GET['color'])){

            $color    = $_GET['color'];

            $products = $products->where('color', $color);
        }

        if(!empty($_GET['size'])){

            $size     = $_GET['size'];

            $products = $products->where('size', $size);
        }

        if(!empty($_GET['show'])){

            $products = $products->where('is_active', '1')->paginate($_GET['show']);

        } else {

            $products = $products->where('is_active', '1')->paginate(6);
        }

        
        return view('website.shop', compact('products'));
    }


    public function productFilter(Request $request){

        $data = $request->all();

        //print_r($data);
        //die;
        
        $url       = "";
        $cat_ids   = "";
        $brand_ids = "";

        if(!empty($data['category'])){
            foreach($data['category'] as $cat){
                if($cat_ids==''){
                    $cat_ids = $cat;
                } else {
                    $cat_ids.=','.$cat;
                }
            }
        }

        if($url==""){
            $url  ='category='.$cat_ids;
        } else {
            $url .='&category='.$cat_ids;
        }

        if(!empty($data['brand'])){
            foreach($data['brand'] as $brand){
                if($brand_ids==''){
                    $brand_ids = $brand;
                } else {
                    $brand_ids.=','.$brand;
                }
            }
        }

        if($url==""){
            $url  ='brand='.$brand_ids;
        } else {
            $url .='&brand='.$brand_ids;
        }

        if(!empty($data['minamount'])){
            if($url==""){
                $url  ='minamount='.$data['minamount'];
            } else {
                $url .='&minamount='.$data['minamount'];
            }
        }

        if(!empty($data['maxamount'])){
            if($url==""){
                $url  ='maxamount='.$data['maxamount'];
            } else {
                $url .='&maxamount='.$data['maxamount'];
            }
        }

        if(!empty($data['sortBy'])){
            if($url==""){
                $url  ='sortBy='.$data['sortBy'];
            } else {
                $url .='&sortBy='.$data['sortBy'];
            }
        }

        if(!empty($data['show'])){
            if($url==""){
                $url  ='show='.$data['show'];
            } else {
                $url .='&show='.$data['show'];
            }
        }

        //echo $url;
        //die;

        return redirect()->route('home.shop', $url);
    }



    public function blog(){
        return view('website.blog');
    }


    public function faq(){
        return view('website.faq');
    }


    public function contact(){
        return view('website.contact');
    }

    /////////////////////////////////////////////////

    public function profile(){
        return "profile-page";
    }

    public function blog_details(){
        return view('website.blog_details');
    }

    public function shopping_cart(){
        return view('website.shopping_cart');
    }


    /////////////////////////////////////////////////

}