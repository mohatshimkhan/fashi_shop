<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\Tag;



class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $products = Product::with('category')->latest();

        //dd($products);

        if(!empty($request->get('search'))){
            $products = $products->where('name', 'like', '%'.$request->get('search').'%');
        }

        $products = $products->paginate(10);

        return view('admin.products.index', compact('products')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories     = Category::where('is_active', 1)->get();
        $sub_categories = SubCategory::where('is_active', 1)->get();
        $tags           = Tag::where('is_active', 1)->get();

        return view('admin.products.create', compact('categories','sub_categories','tags'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($_POST);

        $validator = Validator::make($request->all(), [
            'product_name' => 'required',
        ]);

        if($validator->passes()){

            $product = new Product();

            $product->name         = $request->product_name;

            $product->slug         = Str::slug($request->product_name);

            $product->category_id  = $request->category;

            $product->sub_category_id = $request->sub_category;

            $product->quantity     = $request->quantity;

            $product->price        = $request->price;

            $product->description  = $request->description;

            
            if($request->hasFile('product_image')){

                $image = $request->product_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/products/', $image_new_name); 

                $product->image = $image_new_name;
            }

          /*foreach($request->tags){
                $product->tags()->attach($request->tags);
            }*/
            
            
            $product->is_featured = isset($request->is_featured) ? 1 : 0;

            $product->is_active   = isset($request->is_active)   ? 1 : 0;


            $product->save();

            session()->flash('success', 'Product Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Product Added Successfully'
            ]);

        } else {

            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $categories     = Category::where('is_active', 1)->get();
        $sub_categories = SubCategory::where('is_active', 1)->get();
        $tags           = Tag::where('is_active', 1)->get();

        return view('admin.products.edit', compact('product','categories','sub_categories','tags'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_name' => 'required',
        ]);

        if($validator->passes()){

            $product->name        = $request->product_name;

            $product->slug        = Str::slug($request->product_name);

            $product->category_id = $request->category;

            $product->sub_category_id = $request->sub_category;

            $product->quantity    = $request->quantity;

            $product->price       = $request->price;

            $product->description = $request->description;

            $old_image            = $request->old_product_image;


            if($request->hasFile('product_image')){

                $image = $request->product_image;

                $ext   = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/products/', $image_new_name); 

                $product->image = $image_new_name;

                if(!empty($old_image)){

                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/products/'.$old_image);    
                }
            }

            
          /*foreach($request->tags){
                $product->tags()->sync($request->tags);
            }*/
        

            $product->is_featured = isset($request->is_featured) ? 1 : 0;
            
            $product->is_active   = isset($request->is_active)   ? 1 : 0;


            $product->save();

            session()->flash('success', 'Product Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Product Updated Successfully'
            ]);

        } else {

            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        if($product){
     
            $product->delete();

            session()->flash('success', 'Product Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Product Deleted Successfully'
            ]);
        }
    }

}