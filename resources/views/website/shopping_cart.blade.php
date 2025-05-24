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
                        <span>Shopping Cart</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">

                @if(Session::has('success'))
                    <div class="col-md-12">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ Session::get('success')}}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if(Session::has('error'))
                    <div class="col-md-12">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error')}}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                
                @if(!empty($cartContent))
                
                    <div class="col-lg-12">
                        <div class="cart-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th class="p-name">Product Name</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>#</th>
                                        <th><i class="ti-close"></i></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cartContent as $item)
                                    <tr>
                                        <td class="cart-pic first-row">
                                        <img src="{{ asset('website_assets/img/cart-page/'.$item->options->product_image) }}" alt="{{ asset('website_assets/img/cart-page/'.$item->options->product_image) }}"></td>
                                        <td class="cart-title first-row">
                                            <h5>{{ $item->name }}</h5>
                                        </td>
                                        <td class="p-price first-row">${{ $item->price }}</td>
                                        <td class="qua-col first-row">
                                            <div class="quantity">
                                                <div class="pro-qty">
                                                    <input type="text" class="txtqty" data-id="{{ $item->rowId }}" value="{{ $item->qty }}">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="total-price first-row">${{ $item->qty * $item->price }}</td>
                                        <td class="btn_update_cart primary-btn up-cart mt-5">update
                                        </td>
                                        <td class="close-td first-row" onclick="removeProduct('{{ $item->rowId }}')"><i class="ti-close"></i></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="cart-buttons">
                                    <a href="{{ route('home.shop') }}" class="primary-btn continue-shop">Continue shopping</a>
                                <!--<a href="#" class="primary-btn up-cart" id="btnUpdateCart">Update cart</a>-->
                                </div>
                                <div class="discount-coupon">
                                    <h6>Discount Codes</h6>
                                    <form action="#" class="coupon-form">
                                        <input type="text" placeholder="Enter your codes">
                                        <button type="submit" class="site-btn coupon-btn">Apply</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-4 offset-lg-4">
                                <div class="proceed-checkout">
                                    <ul>
                                        <li class="subtotal">Subtotal <span>${{ Cart::subtotal() }}</span></li>
                                        <li class="cart-total">Total <span>${{ Cart::subtotal() }}</span></li>
                                    </ul>
                                    <a href="{{ route('cart.check_out') }}" class="proceed-btn">PROCEED TO CHECK OUT</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @else 

                    <div class="col-lg-12">No product in the cart!</div>

                @endif

            </div>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

    @endsection


    @section('custom_js')

    <script type="text/javascript">
    
    function updateCart(rowId,qty){

        $.ajax({
            url: '{{ route("cart.updateCart") }}',
            type: 'post',
            data: { rowId:rowId, qty:qty },
            dataType: 'json',
            success: function(response){

                if(response.status==true){
                  window.location.href = "{{ route('cart.index') }}";
                    //alert(response.message);
                } else {
                    alert(response.message);
                }
            }
        });
    }

    function removeProduct(rowId){

        $.ajax({
            url: '{{ route("cart.removeProduct") }}',
            type: 'post',
            data: { rowId:rowId },
            dataType: 'json',
            success: function(response){

                if(confirm("Are you sure to remove this product from cart?"))
                {
                    if(response.status==true){
                      window.location.href = "{{ route('cart.index') }}";
                        //alert(response.message);
                    } else {
                        alert(response.message);
                    } 
                }
            }
        });
    }
    </script>

    <script type="text/javascript">
    $(document).ready(function(){

        $('td.btn_update_cart').click(function(){
            
            txtqty   = parseInt($('input.txtqty').val());
            txtrowid = $('input.txtqty').data("id");

            updateCart(txtrowid,txtqty);
        });
    });
    </script>

    @endsection