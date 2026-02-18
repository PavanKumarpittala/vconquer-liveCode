<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">

    <title>Conquer - Customer Login</title>

    <style>
        .auth .brand-logo img {
            width: 250px;
        }
    </style>
</head>

<body>

    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">

                            <div class="brand-logo">
                                <img src="{{ asset('images/logo-mini.webp') }}" alt="logo">
                            </div>

                            <h4>Hello! let's get started</h4>
                            <h6 class="fw-light">Customer sign in to continue.</h6>

                            {{-- 🔽 IMPORTANT CHANGE IS HERE --}}
                            <form class="pt-3" method="POST" action="{{ route('customer.login.submit') }}">
                                @csrf

                                <div class="form-group">
                                    <input id="email" type="email" placeholder="Email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autofocus>

                                    @error('email')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input id="password" type="password" placeholder="Password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        name="password" required>

                                    @error('password')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mt-3 d-grid gap-2">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn">
                                        SIGN IN
                                    </button>
                                </div>

                                <div class="my-2 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <label class="form-check-label text-muted">
                                            <input type="checkbox" name="remember" class="form-check-input">
                                            Keep me signed in
                                        </label>
                                    </div>
                                </div>

                            </form>
                            {{-- 🔼 IMPORTANT CHANGE ENDS HERE --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}">
        < /cript> <
        script src = "{{ asset('js/template.js') }}" >
    </script>

</body>

</html>
