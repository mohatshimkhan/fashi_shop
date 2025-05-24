<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Session;



class AuthController extends Controller
{
    public function registerSubmit(Request $request){

        $validator = Validator::make($request->all(), [
    		'name'     => 'required|min:3',
    		'email'    => 'required|email|unique:users',
    		'password' => 'required|min:5|confirmed',
    	]);

		if($validator->passes()){
            
            $user = new User;
            $user->name     = $request->name;
            $user->phone_no = $request->phone;
            $user->email    = $request->email;
            $user->password = Hash::make($request->password);
            $user->role_type_id = 2;   // (1=Admin, 2=Customer)

          /*if($request->hasFile('profile_image')){

                $image = $request->profile_image;

                $ext = $image->getClientOriginalExtension();
                $image_new_name = time().'.'.$ext;

                $image->move(public_path().'/uploads/users/', $image_new_name); 

                $user->profile_image = $image_new_name;
            }*/


            $user->save();

            Session::flash('success', 'Registeration succcesful!');

            return response()->json([
                'status' => true,
                'message'=>'Registered succcesfully!'
            ]);

		} else {

			return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
		}

        //dd($request->all());
    }

    public function loginSubmit(Request $request){
        
        //dd($request->all());

        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if($validator->passes()){

            if(Auth::attempt(['email'   => $request->email, 
                              'password'=> $request->password], 
                               $request->get('remember'))){
                

                if(session()->has('url.intended')){
                    return redirect(session()->get('url.intended'));
                }

                return redirect()->route('home.profile');

            } else {

                Session::flash('error','Either email/password is incorrect');

                return redirect()->route('home.login');
            }

        } else {

            return redirect()->route('home.login')
                             ->withErrors($validator)
                             ->withInput($request->only('email'));
        }
    }

    public function profile(){
        return "Profile Page";
    }

    public function logout(){
        
        Auth::logout();

        return redirect()->route('home.login')
                         ->with('success', 'Logout successfully!');
    
    }

}