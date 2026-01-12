<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Login - Brand</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900&display=swap') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome5-overrides.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bs-theme-overrides.css') }}">
    <link rel="stylesheet" href="{{ asset('css/untitled.css') }}">
</head>

<body class="bg-gradient-primary" style="background: #000f3a;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-12 col-xl-10">
            <div class="card shadow-lg o-hidden border-0 my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-flex" style="background: #ffffff;">
                            <i class="fas fa-hospital-alt" style="font-size: 207px;background: #ffffff;padding-top: 0px;margin-top: 134px;margin-left: 148px;color: var(--bs-primary-text-emphasis);"></i>
                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h4 class="text-dark mb-4"><strong>STATION 1</strong></h4>
                                </div>

                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4 text-danger text-center" :status="session('status')" />

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email Address -->
                                    <div class="mb-3">
                                        <x-input-label for="email" :value="__('Email')" />
                                        <x-text-input id="email" class="form-control form-control-user"
                                                      type="email" name="email" :value="old('email')" required autofocus
                                                      autocomplete="username" />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                        <x-input-label for="password" :value="__('Password')" />
                                        <x-text-input id="password" class="form-control form-control-user"
                                                      type="password" name="password" required
                                                      autocomplete="current-password" />
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    <!-- Remember Me -->
{{--                                    <div class="mb-3">--}}
{{--                                        <div class="form-check">--}}
{{--                                            <input id="remember_me" type="checkbox" class="form-check-input"--}}
{{--                                                   name="remember">--}}
{{--                                            <label for="remember_me" class="form-check-label">--}}
{{--                                                {{ __('Remember me') }}--}}
{{--                                            </label>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

                                    <!-- Submit -->
                                    <button class="btn btn-primary d-block btn-user w-100" type="submit"
                                            style="background: var(--bs-primary-text-emphasis); margin:50px 0 130px;">
                                        {{ __('Log in') }}
                                    </button>

{{--                                    <hr>--}}
{{--                                    <a class="btn btn-primary d-block btn-google btn-user w-100 mb-2" href="#">--}}
{{--                                        <i class="fab fa-google"></i>&nbsp; Login with Google--}}
{{--                                    </a>--}}
{{--                                    <hr>--}}
                                </form>

                                <!-- Links -->
{{--                                <div class="text-center">--}}
{{--                                    @if (Route::has('password.request'))--}}
{{--                                        <a class="small" href="{{ route('password.request') }}">--}}
{{--                                            {{ __('Forgot your password?') }}--}}
{{--                                        </a>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                                <div class="text-center">--}}
{{--                                    <a class="small" href="{{ route('register') }}">--}}
{{--                                        {{ __('Create an Account!') }}--}}
{{--                                    </a>--}}
{{--                                </div>--}}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/bs-init.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>
</body>

</html>
