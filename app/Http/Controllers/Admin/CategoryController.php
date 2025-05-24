<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\Category;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $categories = Category::latest();

        if(!empty($request->get('search'))){
            $categories = $categories->where('name', 'like', '%'.$request->get('search').'%');
        }

        $categories = $categories->paginate(10);

        return view('admin.categories.index',compact('categories'));   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.categories.create');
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
          //'slug' => 'required|unique:categories',
        ]);

        if($validator->passes()){

            $category = new Category();

            $category->name  = $request->name;

            $category->slug  = Str::slug($request->name);

            $category->is_active = isset($request->is_active) ? 1:0;

            if($request->hasFile('category_image')){

                $image = $request->category_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/categories/', $image_new_name); 

                $category->image = $image_new_name;
            }

            $category->save();

            session()->flash('success', 'Category Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Category Added Successfully'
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
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $category->name      = $request->name;

            $category->slug      = Str::slug($request->name);

            $category->is_active = isset($request->is_active) ? 1 : 0;

            $old_image           = $request->old_category_image;


            if($request->hasFile('category_image')){

                $image = $request->category_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/categories/', $image_new_name); 

                $category->image = $image_new_name;

                if(!empty($old_image)){

                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/categories/'.$old_image);    
                }
            }

            $category->save();

            session()->flash('success', 'Category Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Category Updated Successfully'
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
    public function destroy(Category $category)
    {
        if($category){
     
            $category->delete();

            session()->flash('success', 'Category Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Category Deleted Successfully'
            ]);
        }
    }

}