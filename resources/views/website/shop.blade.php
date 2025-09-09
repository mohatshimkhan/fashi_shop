    @extends('website.layouts.app')

    @section('content')

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="#"><i class="fa fa-home"></i> Home</a>
                        <span>Shop</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section Begin -->
        
        <!-- Product Shop Section Begin -->
        <section class="product-shop spad">
            <div class="container">
                <form name="frmFilter" id="frmFilter" action="{{ route('shop.filter') }}" method="POST">
                @csrf
                <div class="row">
                    
                    <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1 produts-sidebar-filter">
                        <div class="filter-widget">
                            <h4 class="fw-title">Categories</h4>
                            <div class="fw-brand-check">
                                @if($categories->isNotEmpty())
                                    @foreach($categories as $category)
                                    <div class="bc-item">
                                        <label for="{{ $category->slug }}">
                                            {{ $category->name }}
                                            <input type="checkbox" class="category-label" id="{{ $category->slug }}" name="category[]" value="{{ $category->id }}" {{ (in_array($category->id, $categoriesArray)) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    @endforeach
                                @else
                                    <p>No result found.</p>
                                @endif 
                            </div>
                        </div>
                        <div class="filter-widget">
                            <h4 class="fw-title">Brand</h4>
                            <div class="fw-brand-check">
                                @if($brands->isNotEmpty())
                                    @foreach($brands as $brand)
                                    <div class="bc-item">
                                        <label for="{{ $brand->slug }}">
                                            {{ $brand->name }}
                                            <input type="checkbox" class="brand-label" id="{{ $brand->slug }}" name="brand[]" value="{{ $brand->id }}" 
                                              {{ (in_array($brand->id, $brandsArray)) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    @endforeach
                                @else
                                    <p>No result found.</p>
                                @endif 
                            </div> 
                        </div>

                        <div class="filter-widget">
                            <h4 class="fw-title">Price</h4>
                            <div class="filter-range-wrap">
                                <div class="range-slider">
                                    <div class="price-input">
                                        <input type="text" id="minamount" name="minamount">
                                        <input type="text" id="maxamount" name="maxamount">
                                    </div>
                                </div>
                                <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content" data-min="33" data-max="98">
                                <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                </div>
                            </div>
                            <button type="button" class="filter-btn" id="btnFilter">Filter</button>
                        </div>

                        <div class="filter-widget">
                            <h4 class="fw-title">Color</h4>
                            <div class="fw-color-choose">
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-black" value="black" >
                                    <label class="cs-black" for="cs-black">Black</label>
                                </div>
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-violet" value="violet">
                                    <label class="cs-violet" for="cs-violet">Violet</label>
                                </div>
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-blue" value="blue">
                                    <label class="cs-blue" for="cs-blue">Blue</label>
                                </div>
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-yellow" value="yellow">
                                    <label class="cs-yellow" for="cs-yellow">Yellow</label>
                                </div>
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-red" value="red">
                                    <label class="cs-red" for="cs-red">Red</label>
                                </div>
                                <div class="cs-item">
                                    <input type="radio" class="color-label" name="color[]" id="cs-green" value="green">
                                    <label class="cs-green" for="cs-green">Green</label>
                                </div>
                            </div>
                        </div>

                        <div class="filter-widget">
                            <h4 class="fw-title">Size</h4>
                            <div class="fw-size-choose">
                                <div class="sc-item">
                                    <input type="radio" class="size-label" name="size[]" id="s-size" value="s">
                                    <label for="s-size">s</label>
                                </div>
                                <div class="sc-item">
                                    <input type="radio" class="size-label" name="size[]" id="m-size" value="m">
                                    <label for="m-size">m</label>
                                </div>
                                <div class="sc-item">
                                    <input type="radio" class="size-label" name="size[]" id="l-size" value="l">
                                    <label for="l-size">l</label>
                                </div>
                                <div class="sc-item">
                                    <input type="radio" class="size-label" name="size[]" id="xs-size" value="xs">
                                    <label for="xs-size">xs</label>
                                </div>
                            </div>
                        </div>

                        <div class="filter-widget">
                            <h4 class="fw-title">Tags</h4>
                            <div class="fw-tags">
                                @if($tags->isNotEmpty())
                                    @foreach($tags as $tag)
                                        <a href="{{ route('shop.products_by_tag', $tag->slug) }}">{{ $tag->name }}</a>
                                    @endforeach
                                @else
                                    <p>No result found.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9 order-1 order-lg-2">
                        <div class="product-show-option">
                            <div class="row">
                                <div class="col-lg-7 col-md-7">
                                    <div class="select-option">
                                        <select class="sorting" name="sortBy" id="sortBy">
                                            <option value="">Default Sorting</option>
                                            <option value="title" selected="selected">Title</option>
                                        </select>
                                        <select class="p-show" name="show" id="show">
                                            <option value="">Show:</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-5 text-right">
                                    <p>Show 01- 09 Of 36 Product</p>
                                </div>
                            </div>
                        </div>

                        <div class="product-list">
                            <div class="row">
                                @if($products->isNotEmpty())
                                    @foreach($products as $product)

                                    <div class="col-lg-4 col-sm-6">
                                        <div class="product-item">
                                            <div class="pi-pic">
                                                <img src="{{ asset('website_assets/img/products/product-1.jpg') }}" alt="">
                                                <div class="sale pp-sale">Sale</div>
                                                <div class="icon">
                                                    <i class="icon_heart_alt"></i>
                                                </div>
                                                <ul>
                                                    <li class="w-icon active"><a href="javascript:void(0);" 
                                                    onclick="addToCart(4);"><i class="icon_bag_alt"></i></a></li>
                                                    <li class="quick-view"><a href="#">+ Quick View</a></li>
                                                    <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                                </ul>
                                            </div>
                                            <div class="pi-text">
                                                <div class="catagory-name">Towel</div>
                                                <a href="#">
                                                    <h5>{{ $product->name }}</h5>
                                                </a>
                                                <div class="product-price">
                                                    $ {{ $product->price }}
                                                    <span>$35.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach
                                @else
                                    <p>No result found.</p>
                                @endif

                            </div>
                        </div>

                        <div class="loading-more">
                            {{ $products->withQueryString()->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

                </form>

            </div>
        </section>
        <!-- Product Shop Section End -->

    @endsection

    @section('custom_js')

    <script>
  /*$(".category-label").change(function(){
       applyFilter();
    });

    $(".brand-label").change(function(){
       applyFilter();
    });*/

    $("#btnFilter").click(function(){
        applyFilter();
    });
    

    function applyFilter(){
        
        var categories = [];
        var brands = [];
        var color = [];
        var size = [];

        var currentUrl = '{{ url()->current() }}?';

        $(".category-label").each(function(){            
            if($(this).is(":checked") == true){
                categories.push($(this).val());
            }
        });

        $(".brand-label").each(function(){            
            if($(this).is(":checked") == true){
                brands.push($(this).val());
            }
        });

        $(".color-label").each(function(){            
            if($(this).is(":checked") == true){
                color.push($(this).val());
            }
        });

        $(".size-label").each(function(){            
            if($(this).is(":checked") == true){
                size.push($(this).val());
            }
        });

        //console.log(brands.toString());

        if(categories.length > 0){
            currentUrl += 'categories='+categories.toString();
        }    

        if(brands.length > 0){
            currentUrl += '&brands='+brands.toString();
        }

        if(color.length > 0){
            currentUrl += '&color='+color.toString();
        }

        if(size.length > 0){
            currentUrl += '&size='+size.toString();
        }

        currentUrl += '&minprice='+$('#minamount').val()+'&maxprice='+$('#maxamount').val();


        window.location.href = currentUrl;
    }   
    </script>  


    @endsection