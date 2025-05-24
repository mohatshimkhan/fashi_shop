<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

use App\Models\CouponCode;

class CouponCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $couponCodes = CouponCode::latest();

        if(!empty($request->get('search'))){
            $couponCodes = $couponCodes->where('name', 'like', '%'.$request->get('search').'%');
        }

        $couponCodes = $couponCodes->paginate(10);

        return view('admin.coupon_codes.index', compact('couponCodes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.coupon_codes.create');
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
            'code_name' => 'required',
        ]);

        if($validator->passes()){

            $couponCode = new CouponCode();

            $couponCode->code_name  = $request->code_name;

            $couponCode->code_type  = $request->code_type;

            $couponCode->code_value = $request->code_value;

            $couponCode->start_date = $request->start_date;

            $couponCode->end_date   = $request->end_date;

            $couponCode->minimum_billing  = $request->minimum_billing;

            $couponCode->maximum_discount = $request->maximum_discount  ;

            $couponCode->is_active = isset($request->is_active) ? 1:0;


            $couponCode->save();

            session()->flash('success', 'Coupon Code Added Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Coupon Code Added Successfully'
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
     * @param  \App\Models\CouponCode  $couponCode
     * @return \Illuminate\Http\Response
     */
    public function show(CouponCode $couponCode)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CouponCode  $couponCode
     * @return \Illuminate\Http\Response
     */
    public function edit(CouponCode $couponCode)
    {
        //dd($couponCode);

        return view('admin.coupon_codes.edit', compact('couponCode'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CouponCode  $couponCode
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CouponCode $couponCode)
    {
        $validator = Validator::make($request->all(), [
            'code_name' => 'required',
        ]);

        if($validator->passes()){

            $couponCode->code_name  = $request->code_name;

            $couponCode->code_type  = $request->code_type;

            $couponCode->code_value = $request->code_value;

            $couponCode->start_date = $request->start_date;

            $couponCode->end_date   = $request->end_date;

            $couponCode->minimum_billing  = $request->minimum_billing;

            $couponCode->maximum_discount = $request->maximum_discount  ;

            $couponCode->is_active  = isset($request->is_active) ? 1:0;


            $couponCode->save();

            session()->flash('success', 'Coupon Code Updated Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Coupon Code Updated Successfully'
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
     * @param  \App\Models\CouponCode  $couponCode
     * @return \Illuminate\Http\Response
     */
    public function destroy(CouponCode $couponCode)
    {
        if($couponCode){
     
            $couponCode->delete();

            session()->flash('success', 'Coupon Code Deleted Successfully');

            return response()->json([
                'status'   => true,
                'messsage' => 'Coupon Code Deleted Successfully'
            ]);
        }
    }
}