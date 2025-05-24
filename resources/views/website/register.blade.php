    @extends('website.layouts.app')

    @section('content')

    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="{{ route('home.index') }}"><i class="fa fa-home"></i> Home</a>
                        <span>Register</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Form Section Begin -->

    <!-- Register Section Begin -->
    <div class="register-login-section spad">
        <div class="container">

            @if(Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            @if(Session::has('error'))
                <div class="alert alert-danger">
                    {{ Session::get('error') }}
                </div>
            @endif
            
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="register-form">
                        <h2>Register</h2>
                        <form name="registerForm" id="registerForm" method="post" action="" enctype="multipart/form-data">
                            <div class="group-input">
                                <label for="name">Name *</label>
                                <input type="text" name="name" id="name">
                                <p></p>
                            </div>
                            <div class="group-input">
                                <label for="name">Phone </label>
                                <input type="text" name="phone" id="phone">
                                <p></p>
                            </div>
                            <div class="group-input">
                                <label for="username">Email *</label>
                                <input type="text" name="email" id="email">
                                <p></p>
                            </div>
                            <div class="group-input">
                                <label for="pass">Password *</label>
                                <input type="password" name="password" id="password">
                                <p></p>
                            </div>
                            <div class="group-input">
                                <label for="con-pass">Confirm Password *</label>
                                <input type="password" name="password_confirmation" id="password_confirmation">
                                <p></p>
                            </div>
                            <button type="submit" name="submit" id="submit" class="site-btn register-btn">REGISTER</button>
                        </form>
                        <div class="switch-login">
                            <a href="{{ route('home.login') }}" class="or-login">Or Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Register Form Section End -->

    @endsection

    @section('custom_js')

    <script type="text/javascript">
        
    $("#registerForm").submit(function(event){

        event.preventDefault();

       //$("button[type=submit]").prop('disabled', true);

        $.ajax({
            url:'{{ route("auth.registerSubmit") }}',
            type:'post',
            data : new FormData(this),
            dataType: 'json',
            processData: false,
            contentType: false,
            success:function(response){

                //console.log(response);

              //$("button[type=submit]").prop('disabled', false);

                if(response['status'] == true){

                    window.location.href='{{ route("home.login") }}';

                } else {

                    //console.log(response['status']);

                    var errors = response['errors'];

                    if(errors['name']){
                        $('#name').siblings('p').addClass('invalid-feedback').html(errors['name'])
                        $('#name').addClass('is-invalid');
                    } else {
                        $('#name').siblings('p').removeClass('invalid-feedback').html('')
                        $('#name').removeClass('is-invalid');
                    }

                    if(errors['email']){
                        $('#email').siblings('p').addClass('invalid-feedback').html(errors['email'])
                        $('#email').addClass('is-invalid');
                    } else {
                        $('#email').siblings('p').removeClass('invalid-feedback').html('')
                        $('#email').removeClass('is-invalid');
                    }

                    if(errors['password']){
                        $('#password').siblings('p').addClass('invalid-feedback').html(errors['password'])
                        $('#password').addClass('is-invalid');
                    } else {
                        $('#password').siblings('p').removeClass('invalid-feedback').html('')
                        $('#password').removeClass('is-invalid');
                    }
                    
                }

            }, error:function(jqXHR, exception){ //jqXHR, exception
                console.log("Something went wrong:");
            }

        });

    });

    </script>


    @endsection