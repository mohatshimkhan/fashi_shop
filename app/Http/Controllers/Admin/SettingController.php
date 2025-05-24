<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\Setting;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $settings = Setting::latest();

        if(!empty($request->get('search'))){
            $settings = $settings->where('name', 'like', '%'.$request->get('search').'%');
        }

        $settings = $settings->paginate(10);

        return view('admin.settings.index', compact('settings')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.settings.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $setting = new Setting();

            $setting->name      = $request->name;
            $setting->email     = $request->email;
            $setting->phone     = $request->phone_no;
            $setting->address   = $request->address;
            $setting->copyright = $request->copyright;
            $setting->facebook  = $request->facebook;
            $setting->twitter   = $request->twitter;
            $setting->linkedin  = $request->linkedin;
            $setting->pinterest = $request->pinterest;

            if($request->hasFile('logo_image')){

                $image = $request->logo_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/settings/', $image_new_name); 

                $setting->logo_image = $image_new_name;
            }

            $setting->save();

            $request->session()->flash('success', 'Setting Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Setting Added Successfully'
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
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function show(Setting $setting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function edit(Setting $setting)
    {
        //dd($setting);
        return view('admin.settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Setting $setting)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $setting->name      = $request->name;
            $setting->email     = $request->email;
            $setting->phone     = $request->phone_no;
            $setting->address   = $request->address;
            $setting->copyright = $request->copyright;
            $setting->facebook  = $request->facebook;
            $setting->twitter   = $request->twitter;
            $setting->linkedin  = $request->linkedin;
            $setting->pinterest = $request->pinterest;

            $old_image          = $request->old_logo_image;

            if($request->hasFile('logo_image')){

                $image = $request->logo_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/settings/', $image_new_name); 

                $setting->logo_image = $image_new_name;

                if(!empty($old_image)){
                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/settings/'.$old_image);    
                }
            }

            $setting->save();

            $request->session()->flash('success', 'Settting Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Settting Updated Successfully'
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
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function destroy(Setting $setting)
    {
        if($setting){
     
            $setting->delete();

            $request->session()->flash('success', 'Setting Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Setting Deleted Successfully'
            ]);
        }
    }
}