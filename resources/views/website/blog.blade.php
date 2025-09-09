    @extends('website.layouts.app')

    @section('content')

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="#"><i class="fa fa-home"></i> Home</a>
                        <span>Blog</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Blog Section Begin -->
    <section class="blog-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1">
                    <div class="blog-sidebar">
                        <div class="search-form">
                            <h4>Search</h4>
                            <form name="frmSearchPost" id="frmSearchPost" method="get" action="{{ route('home.blog_search') }}">
                                <input type="text" name="query" id="query" placeholder="Search . . .  " value="{{ old('query') }}">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="blog-catagory">
                            <h4>Categories</h4>
                            <ul>
                                @if($post_categories->isNotEmpty())
                                    @foreach($post_categories as $post_category)
                                    <li><a href="{{ url("blog?category=$post_category->id") }}">{{ $post_category->name }}</a></li>
                                    @endforeach
                                @else
                                    <p>No result found.</p>
                                @endif  
                            </ul>
                        </div>
                        <div class="recent-post">
                            <h4>Recent Post</h4>

                            <div class="recent-blog">
                            @if($posts->isNotEmpty())
                                @foreach($recent_posts as $recent_post)
                                <a href="{{ route('home.blog_details',[$recent_post->id]) }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('website_assets/img/blog/recent-1.jpg') }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>{{ $recent_post->title }}</h6>
                                        <p>{{ $recent_post->post_category->name }} <span>- {{ $recent_post->created_at->format('M d, Y') }}</span></p>
                                    </div>
                                </a>
                                @endforeach
                            @else
                                <p>No result found.</p> 
                            @endif    
                            </div>
                        </div>

                    <!--<div class="blog-tags">
                            <h4>Product Tags</h4>
                            <div class="tag-item">
                                <a href="#">Towel</a>
                                <a href="#">Shoes</a>
                                <a href="#">Coat</a>
                                <a href="#">Dresses</a>
                                <a href="#">Trousers</a>
                                <a href="#">Men's hats</a>
                                <a href="#">Backpack</a>
                            </div>
                        </div>-->
                    </div>
                </div>
                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="row">
                        @if($posts->isNotEmpty())
                            @foreach($posts as $post)

                            <div class="col-lg-6 col-sm-6">
                                <div class="blog-item">
                                    <div class="bi-pic">
                                        <img src="{{ asset('website_assets/img/blog/'. $post->featured_image) }}" alt="">
                                    </div>
                                    <div class="bi-text">
                                        <a href="{{ route('home.blog_details',[$post->id]) }}">
                                            <h4>{{ $post->title }}</h4>
                                        </a>
                                        <p>{{ $post->post_category->name }} <span>- {{ $post->created_at->format('M d, Y') }}</span></p>
                                    </div>
                                </div>
                            </div>

                            @endforeach

                        @else
                                <p>No result found.</p> 
                        @endif
                        
                        <div class="col-lg-12">
                            <div class="loading-more">
                                {{ $posts->withQueryString()->links('pagination::bootstrap-4') }}
                                <!--<i class="icon_loading"></i>
                                <a href="#">
                                    
                                </a>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Section End -->



    @endsection