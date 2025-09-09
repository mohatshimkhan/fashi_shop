<footer class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="footer-left">
                    <div class="footer-logo">
                        <a href="{{ route('home.index') }}"><img src="{{ asset('uploads/settings/'. $siteSettings->footer_logo_image) }}" alt=""></a>
                    </div>
                    <ul>
                        <li>Address: {{ $siteSettings->address }}</li>
                        <li>Phone:   {{ $siteSettings->phone }}</li>
                        <li>Email:   {{ $siteSettings->email }}</li>
                    </ul> 
                    <div class="footer-social">
                        <a href="{{ $siteSettings->facebook }}"><i class="fa fa-facebook"></i></a>
                        <a href="{{ $siteSettings->instagram }}"><i class="fa fa-instagram"></i></a>
                        <a href="{{ $siteSettings->twitter }}"><i class="fa fa-twitter"></i></a>
                        <a href="{{ $siteSettings->pinterest }}"><i class="fa fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 offset-lg-1">
                <div class="footer-widget">
                    <h5>Information</h5>
                    <ul>
                        <li><a href="{{ route('home.faq') }}">faq</a></li>
                        <li><a href="{{ route('home.contact') }}">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="footer-widget">
                    <h5>My Account</h5>
                    <ul>
                        <li><a href="#">My Account</a></li>
                        <li><a href="{{ route('home.contact') }}">Contact</a></li>
                        <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                        <li><a href="{{ route('home.shop') }}">Shop</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="newslatter-item">
                    <h5>Join Our Newsletter Now</h5>
                    <p>Get E-mail updates about our latest shop and special offers.</p>
                    <form action="#" class="subscribe-form">
                        <input type="text" placeholder="Enter Your Mail">
                        <button type="button">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-reserved">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="copyright-text">
                        {{ $siteSettings->copyright }}
                    </div>
                    <div class="payment-pic">
                        <img src="{{ asset('uploads/settings/'. $siteSettings->footer_payment_method_image) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>