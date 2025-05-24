    @extends('website.layouts.app')

    @section('content')

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('home.index') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('home.shop') }}">Shop</a>
                        <span>Check Out</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Shopping Cart Section Begin -->
    <section class="checkout-section spad">
        <div class="container">
            <form name="checkoutForm" id="checkoutForm" method="post" class="checkout-form" action="#" >
                <div class="row">
                    <div class="col-lg-6">
                        <div class="checkout-content">
                            <a href="{{ route('home.login') }}" class="content-btn">Click Here To Login</a>
                        </div>
                        <h4>Biiling Details</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="fir">First Name<span>*</span></label>
                                <input type="text" id="first_name" name="first_name" 
                                value="{{ (!empty($customerAddress)) ? $customerAddress->first_name : '' }}">
                            </div>
                            <div class="col-lg-6">
                                <label for="last">Last Name<span>*</span></label>
                                <input type="text" id="last_name" name="last_name" 
                                value="{{ (!empty($customerAddress)) ? $customerAddress->last_name : '' }}">
                            </div>
                            
                            <div class="col-lg-12">
                                <label for="street">Address<span>*</span></label>
                                <input type="text" name="address" id="address" class="street-first"
                                value="{{ (!empty($customerAddress)) ? $customerAddress->address : '' }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="town">City<span>*</span></label>
                                <input type="text" name="city" id="city" value="{{ (!empty($customerAddress)) ? $customerAddress->city : '' }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="town">State<span>*</span></label>
                                <input type="text" name="state" id="state" value="{{ (!empty($customerAddress)) ? $customerAddress->state : '' }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="zip">Pincode / ZIP (optional)</label>
                                <input type="text" name="pin_code" id="pin_code" value="{{ (!empty($customerAddress)) ? $customerAddress->pin_code : '' }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="cun">Country<span>*</span></label>
                                <select name="country" id="country" class="form-control">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                <option value="{{ $country->id }} {{
(!empty($customerAddress) && $customerAddress->country_id == $country->id) ? 'selected' : '' }}>{{ $country->country_name }}</option>
                                @endforeach
                                </select><br>
                            </div>
                            <div class="col-lg-6">
                                <label for="email">Email Address<span>*</span></label>
                                <input type="text" name="email" id="email" value="{{ (!empty($customerAddress)) ? $customerAddress->email : '' }}">
                            </div>
                            <div class="col-lg-6">
                                <label for="phone">Phone<span>*</span></label>
                                <input type="text" name="phone_no" id="phone_no" value="{{ (!empty($customerAddress)) ? $customerAddress->phone_no : '' }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="phone">Notes<span>*</span></label>
                                <input type="text" name="notes" id="notes" value="{{ (!empty($customerAddress)) ? $customerAddress->notes : '' }}">
                            </div>
                        <!--<div class="col-lg-12">
                                <div class="create-item">
                                    <label for="acc-create">
                                        Create an account?
                                        <input type="checkbox" id="acc-create">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>-->
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="checkout-content">
                            <input type="text" placeholder="Enter Your Coupon Code">
                        </div>
                        <div class="place-order">
                            <h4>Your Order</h4>
                            <div class="order-total">
                                <ul class="order-table">
                                    <li>Product <span>Total</span></li>

                                    @foreach(Cart::content() as $item)

                                        <li class="fw-normal"> {{ $item->name }} 
                                            X {{ $item->qty }} <span> $ {{ $item->price }}</span>
                                        </li>

                                    @endforeach

                                    <li class="fw-normal">Subtotal <span>$ {{ Cart::subtotal() }} </span></li>
                                    <li class="total-price">Total <span>$ {{ Cart::subtotal() }}</span></li>
                                </ul>
                                <div class="payment-check">
                                    
                                    <h4>Payment Method</h4>
                                    
                                    <div class="pc-item">
                                        <label for="pc-check">
                                            Cash On Delivery
                                            <input type="checkbox" name="payment_method" id="pc-check" value="COD" checked>
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>

                                    <div class="pc-item"></div>

                                    <div class="pc-item">
                                        <label for="pc-paypal">
                                            Paypal
                                            <input type="checkbox" name="payment_method" id="pc-paypal" value="Paypal" disabled>
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="order-btn">
                                    <button type="submit" class="site-btn place-btn">Place Order</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

    @endsection




    @section('custom_js')

    <script type="text/javascript">
        
    $("#checkoutForm").submit(function(event){

        event.preventDefault();

        //$("button[type=submit]").prop('disabled', true);

        $.ajax({
            url:'{{ route("cart.checkoutSubmit") }}',
            type:'post',
            data : new FormData(this),
            dataType: 'json',
            processData: false,
            contentType: false,
            success:function(response){

                //console.log(response);

              //$("button[type=submit]").prop('disabled', false);

                if(response['status'] == true){

                    window.location.href='{{ route("cart.thankyou") }}';

                } else {

                    //console.log(response['status']);

                    var errors = response['errors'];

                    if(errors['first_name']){
                        $('#first_name').siblings('p').addClass('invalid-feedback').html(errors['first_name'])
                        $('#first_name').addClass('is-invalid');
                    } else {
                        $('#first_name').siblings('p').removeClass('invalid-feedback').html('')
                        $('#first_name').removeClass('is-invalid');
                    }

                    if(errors['last_name']){
                        $('#last_name').siblings('p').addClass('invalid-feedback').html(errors['last_name'])
                        $('#last_name').addClass('is-invalid');
                    } else {
                        $('#last_name').siblings('p').removeClass('invalid-feedback').html('')
                        $('#last_name').removeClass('is-invalid');
                    }
                }

            }, error:function(jqXHR, exception){ //jqXHR, exception
                console.log("Something went wrong:");
            }

        });

    });

    </script>

    @endsection