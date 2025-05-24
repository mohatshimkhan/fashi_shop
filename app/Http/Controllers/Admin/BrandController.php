<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;


class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $brands = Brand::latest();

        if(!empty($request->get('search'))){
            $brands = $brands->where('name', 'like', '%'.$request->get('search').'%');
        }

        $brands = $brands->paginate(10);

        return view('admin.brands.index',compact('brands'));   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.brands.create');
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
            'name' => 'required',
        ]);

        if($validator->passes()){

            $brand = new Brand();

            $brand->name  = $request->name;

            $brand->slug  = Str::slug($request->name);

            $brand->is_active = isset($request->is_active) ? 1 : 0;

          /*if($request->hasFile('brand_image')){

                $image = $request->brand_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/brands/', $image_new_name); 

                $brand->image = $image_new_name;
            }*/

            $brand->save();

            $request->session()->flash('success', 'Brand Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Brand Added Successfully'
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
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brand $brand)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $brand->name  = $request->name;

            $brand->slug  = Str::slug($request->name);

            $brand->is_active = isset($request->is_active) ? 1 : 0;

            $old_image = $request->old_category_image;

          /*if($request->hasFile('brand_image')){

                $image = $request->brand_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/brands/', $image_new_name); 

                $brand->image = $image_new_name;

                if(!empty($old_image)){
                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/brands/'.$old_image);    
                }
            }*/

            $brand->save();

            $request->session()->flash('success', 'Brand Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Brand Updated Successfully'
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
     * @param  \App\Models\Brand  $brand
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        if($brand){
     
            $brand->delete();

            session()->flash('success', 'Brand Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Brand Deleted Successfully'
            ]);
        }
    }

}