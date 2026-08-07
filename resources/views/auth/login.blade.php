<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITSM Frontdesk - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('src/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('src/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/pages/auth.css') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('src/vendors/toastify/toastify.css') }}">
</head>

<body>
    <div id="auth">

        @include('layouts.flasher')

        <div class="row h-100">
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-left">
                </div>
            </div>
            <div class="col-lg-5 col-12">
                <div id="auth-right" class="row align-items-center">
                    <div>
                        <h2 class="auth-title">Login as <b>Frontdesk Personnel.</b></h2>
                        <hr class="my-4">
                        <form action="{{ route('toLogin') }}" method="POST" id="loginForm">
                            @csrf
                            <div class="form-group position-relative has-icon-left mb-3">
                                <input type="text" name="email" class="form-control form-control-xl"
                                    placeholder="Your email" autofocus>
                                <div class="form-control-icon">
                                    <i class="bi bi-envelope mx-1"></i>
                                </div>
                            </div>
                            <div class="form-group position-relative has-icon-left mb-3">
                                <input type="password" name="password" class="form-control form-control-xl"
                                    placeholder="Your password" id="password-field">
                                <div class="form-control-icon">
                                    <i class="bi bi-key mx-1"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <div class="checkbox">
                                        <input type="checkbox" id="show-password-box" class="form-check-input">
                                        <label for="show-password-box">Show password</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-3">
                                Let Me in
                            </button>
                        </form>
                        <hr class="mt-5">
                        <div class="text-lg fs-5">
                            <p class='text-gray-600'>
                                Need an IT support instead of here?<a href="{{ route('form') }}"
                                    class="font-bold ms-1">Fill form</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>

<script src="{{ asset('src/js/jquery.min.js') }}"></script>
<script src="{{ asset('src/vendors/toastify/toastify.js') }}"></script>
<script src="{{ asset('src/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
<link rel="stylesheet" href="{{ asset('src/vendors/sweetalert2/sweetalert2.min.css') }}">

<script>
    $(function() {
        let errorMessage = $(".error-message").data("message");
        let infoMessage = $(".info-message").data("message");

        if (errorMessage) {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: errorMessage,
                confirmButtonText: 'Try Again'
            });
        }

        if (infoMessage) {
            Toastify({
                text: infoMessage,
                close: true,
                duration: 5000,
                backgroundColor: "linear-gradient(to right, #486de8, #55b6d9)",
            }).showToast();
        }

        // Show Password-start
        let showPassword = function(showing) {
            if (showing.is(":checked")) {
                $("#password-field").attr("type", "text");
            } else {
                $("#password-field").attr("type", "password");
            }
        };

        $("#show-password-box").change(function() {
            showPassword($(this));
        });

        showPassword($("#show-password-box"));
        // Show Password-end

        $("#loginForm").submit(function(e) {
            e.preventDefault();
            
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                type: "POST",
                url: url,
                data: form.serialize(),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect_url;
                    }
                },
                error: function(xhr) {
                    let message = 'Login Failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: message,
                        confirmButtonText: 'Try Again'
                    });
                }
            });
        });
    });
</script>

</html>
