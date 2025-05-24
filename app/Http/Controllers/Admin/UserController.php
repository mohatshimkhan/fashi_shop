<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;


use App\Models\User;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::latest();

        if(!empty($request->get('search'))){
            $users = $users->where('name', 'like', '%'.$request->get('search').'%');
        }

        $users = $users->paginate(10);

        return view('admin.users.index', compact('users'));  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.users.create');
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

            $user = new User();

            $user->name  = $request->name;
            $user->email = $request->email;

            if(!empty($request->password)){
                $user->password =  Hash::make($request->password);
            }
            
            $user->phone_no     = $request->phone_no;
            $user->role_type_id = $request->role_type;

            if($request->hasFile('profile_image')){

                $image = $request->profile_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/users/', $image_new_name); 

                $user->profile_image = $image_new_name;
            }

            $user->is_active = isset($request->is_active) ? 1 : 0;

            $user->save();

            $request->session()->flash('success', 'User Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'User Added Successfully'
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
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if($validator->passes()){

            $user->name         = $request->name;
            $user->email        = $request->email;
            
            if(!empty($request->password)){
                $user->password = Hash::make($request->password);
            }
            
            $user->phone_no     = $request->phone_no;
            $user->role_type_id = $request->role_type;

            $old_image          = $request->old_profile_image;

            if($request->hasFile('profile_image')){

                $image = $request->profile_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/users/', $image_new_name); 

                $user->profile_image = $image_new_name;

                if(!empty($old_image)){
                    //Delete previous image from uploads folder.
                    File::delete(public_path().'/uploads/users/'.$old_image);    
                }
            }

            $user->save();

            $request->session()->flash('success', 'User Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'User Updated Successfully'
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
    public function destroy(User $user)
    {
        if($user){
     
            $user->delete();

            $request->session()->flash('success', 'User Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'User Deleted Successfully'
            ]);
        }
    }
}