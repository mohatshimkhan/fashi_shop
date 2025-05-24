<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Country;

use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Session;

class CartController extends Controller
{
    public function index(){

        $cartContent = Cart::content();
        
        //dd($cartContent);

        return view('website.shopping_cart', compact('cartContent'));
    }

    public function addToCart(Request $request){
        
        $product = Product::find($request->id);

        if($product==null){

            return response()->json([
                'status'  => false,
                'message' => 'product not found!',
            ]);
        }

        if(Cart::count()>0){
            
            return response()->json([
                'status'  => false,
                'message' => 'product already exists in the cart!',
            ]);

        } else {

            Cart::add($product->id, $product->name, 1, $product->price, ['product_image'=>
                (!empty($product->image) ? $product->image: '')]);

            return response()->json([
                'status'  => true,
                'message' => 'product added to cart successfully!',
            ]);
        }

    }

    public function updateCart(Request $request){

        $rowId = $request->rowId;
        $qty   = $request->qty;

        Cart::update($rowId, $qty);

        Session::flash('success', 'Cart updated succesfully');

        return response()->json([
            'status'  => true,
            'message' => 'Cart updated succesfully!',
        ]);
    }

    public function removeProduct(Request $request){

        $item = Cart::get($request->rowId);

        if($item==null){

            Session::flash('error', 'Product not found in cart!');

            return response()->json([
                'status'  => false,
                'message' => 'Product removed from cart!',
            ]);  
        }
        
        Cart::remove($request->rowId);

        return response()->json([
            'status'  => true,
            'message' => 'Product removed from cart!',
        ]);  
    }

    public function checkout(){

        $countries = Country::orderBy('country_name','ASC')
                            ->where('is_active',1)
                            ->where('delete_flag',0)
                            ->get();

        $userId = Auth::user()->id;
        $customerAddress = CustomerAddress::where('user_id', $userId)->first();

        if(Cart::count()==0){
            return redirect()->route('cart.index');
        }

        if(Auth::check() == false){

            if(!session()->has('url.intended')){
                session(['url.intended'=> url()->current()]);
            }

            return redirect()->route('home.login');
        }

        session()->forget('url.intended');

        return view('website.check_out', compact('countries','customerAddress'));

    }

    public function checkoutSubmit(Request $request){
        
        //dd($request->all());

        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
          //'last_name' => 'required',
          //'email' => 'required',
          //'address' => 'required',
          //'city' => 'required',
          // 'country' => 'required',
          //'pin_code' => 'required',
        ]);

        if($validator->passes()){

            $user = Auth::user();

            CustomerAddress::updateOrCreate(['user_id'=> $user->id],[
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'phone_no'   => $request->phone_no,
                'address'    => $request->address,
                'city'       => $request->city,
                'state'      => $request->state,
                'pin_code'   => $request->pin_code,
                'country_id' => $request->country,
            ]);


            if($request->payment_method=='COD'){

                $shipping=0;
                $discount=0;
                $subTotal   = Cart::subtotal(2,'.','');
                $grandTotal = $subTotal+$shipping;

                $order = new Order();
                
                $order->order_date       = date('Y-m-d');
                $order->customer_id      = Auth::user()->id;
                $order->coupon_code_id   = '';
                $order->currency         = '';
                $order->sub_total_amount = $subTotal;
                $order->discount_amount  = $discount;
                $order->shipping_amount  = $shipping;
                $order->grand_total_amount = $grandTotal;
                $order->payment_method   = $request->payment_method;
                $order->payment_status   = 'NotPaid';       //paid,notpaid
                $order->delivery_date    = '';
                $order->order_status     = 'Pending';      //pending,shipped,delivered,cancelled.
                $order->notes            = $request->notes;

                $order->save();


                foreach(Cart::content() as $item){
                
                    $orderDetail = new OrderDetail();

                    $orderDetail->order_id     = $order->id;
                    $orderDetail->product_id   = $item->id;
                    $orderDetail->product_name = $item->name;
                    $orderDetail->quantity     = $item->qty;
                    $orderDetail->price        = $item->price;
                    $orderDetail->amount       = ($item->qty*$item->price);

                    $orderDetail->save();
                }

                Session::flash('success', 'Your order has been placed !');

                return response()->json([
                    'status' => true,
                    'message' => "Order placed Successfully",
                ]);

            } else {

            
            }

        } else {

            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
                'message' => "Please fix the errors",
            ]);
        }
    
    }


    public function thankyou()
    {
        return "ThankYou-Page";
    }



}