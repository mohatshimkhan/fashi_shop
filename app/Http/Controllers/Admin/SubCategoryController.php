<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\SubCategory;
use App\Models\Category;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sub_categories = SubCategory::latest();

        if(!empty($request->get('search'))){
            $sub_categories = $sub_categories->where('name', 'like', '%'.$request->get('search').'%');
        }

        $sub_categories = $sub_categories->paginate(10);

        return view('admin.sub_categories.index',compact('sub_categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::where('is_active', 1)->get();
        return view('admin.sub_categories.create', compact('categories'));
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
          //'slug' => 'required|unique:sub_categories',
        ]);

        if($validator->passes()){

            $sub_category = new SubCategory();

            $sub_category->name = $request->name;

            $sub_category->slug = Str::slug($request->name);

            $sub_category->category_id = $request->category;

            $sub_category->is_active = isset($request->is_active) ? 1:0;

            if($request->hasFile('sub_category_image')){

                $image = $request->sub_category_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/sub_categories/', $image_new_name); 

                $sub_category->image = $image_new_name;
            }

            $sub_category->save();

            session()->flash('success', 'Sub Category Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Sub Category Added Successfully'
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(SubCategory $subCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(SubCategory $subCategory)
    {
        $categories = Category::where('is_active', 1)->get();

        return view('admin.sub_categories.edit', compact('subCategory','categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $sub_category        = SubCategory::findOrFail($id);

            $sub_category->name  = $request->name;

            $sub_category->slug  = Str::slug($request->name);

            $sub_category->category_id = $request->category;

            $sub_category->is_active = isset($request->is_active) ? 1 : 0;

            $old_image  = $request->old_sub_category_image;

            if($request->hasFile('sub_category_image')){

                $image = $request->sub_category_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/sub_categories/', $image_new_name); 

                $sub_category->image = $image_new_name;

                if(!empty($old_image)){

                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/sub_categories/'.$old_image);    
                }
            }

            $sub_category->save();

            session()->flash('success', 'Sub Category Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Sub Category Updated Successfully'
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubCategory $subCategory)
    {
        if($sub_category){
     
            $sub_category->delete();

            session()->flash('success', 'Sub Category Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Sub Category Deleted Successfully'
            ]);
        }
    }

}