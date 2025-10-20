<x-app-layout>
    <x-slot name="title">
        Login
    </x-slot>

    <section class="normal-breadcrumb set-bg" data-setbg="{{ asset('img/normal-breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="normal__breadcrumb__text">
                        <h2>Login</h2>
                        <p>Welcome to the official Anime blog.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="login spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="login__form">
                        <h3>Login</h3>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="input__item">
                                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email address">
                                <span class="icon_mail"></span>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;" />


                            <div class="input__item">
                                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password">
                                <span class="icon_lock"></span>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;" />


                            <div class="block mt-4" style="text-align: left; margin-top: 15px; margin-bottom: 15px;">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox" name="remember">
                                    <span style="color: white; padding-left: 5px;">{{ __('Remember me') }}</span>
                                </label>
                            </div>

                            <button type="submit" class="site-btn">Login Now</button>
                        </form>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forget_pass">Forgot Your Password?</a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="login__register">
                        <h3>Dont’t Have An Account?</h3>
                        <a href="{{ route('register') }}" class="primary-btn">Register Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </x-app-layout>