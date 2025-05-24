<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\Tag;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tags = Tag::latest();

        if(!empty($request->get('search'))){
            $tags = $tags->where('name', 'like', '%'.$request->get('search').'%');
        }

        $tags = $tags->paginate(10);

        return view('admin.tags.index',compact('tags')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.tags.create');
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

            $tag = new Tag();

            $tag->name  = $request->name;

            $tag->slug  = Str::slug($request->name);

            $tag->is_active = isset($request->is_active) ? 1 : 0;

            $tag->save();

            session()->flash('success', 'Tag Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Tag Added Successfully'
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
     * @param  \App\Models\Tags  $tags
     * @return \Illuminate\Http\Response
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tags  $tags
     * @return \Illuminate\Http\Response
     */
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tags  $tags
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tag $tag)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $tag->name      = $request->name;

            $tag->slug      = Str::slug($request->name);

            $tag->is_active = isset($request->is_active) ? 1 : 0;

            $tag->save();

            session()->flash('success', 'Tag Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Tag Updated Successfully'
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
     * @param  \App\Models\Tags  $tags
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tag $tag)
    {
        if($tag){
     
            $tag->delete();

            session()->flash('success', 'Tag Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Tag Deleted Successfully'
            ]);
        }
    }

}