<x-app-layout>
    <x-slot name="title">
        Sign Up
    </x-slot>

    <section class="normal-breadcrumb set-bg" data-setbg="{{ asset('img/normal-breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="normal__breadcrumb__text">
                        <h2>Sign Up</h2>
                        <p>Welcome to the official Anime blog.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="signup spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="login__form">
                        <h3>Sign Up</h3>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="input__item">
                                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Your Name">
                                <span class="icon_profile"></span>
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;"/>

                            <div class="input__item">
                                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Email address">
                                <span class="icon_mail"></span>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;"/>

                            <div class="input__item">
                                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Password">
                                <span class="icon_lock"></span>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;"/>

                            <div class="input__item">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                                <span class="icon_lock"></span>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" style="color: #e53e3e; font-size: 14px; margin-top: 5px;"/>

                            <button type="submit" class="site-btn">Register Now</button>
                        </form>
                        <h5>Already have an account? <a href="{{ route('login') }}">Log In!</a></h5>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="login__social__links">
                        <h3>Login With:</h3>
                        <ul>
                            <li><a href="#" class="facebook"><i class="fa fa-facebook"></i> Sign in With Facebook</a></li>
                            <li><a href="#" class="google"><i class="fa fa-google"></i> Sign in With Google</a></li>
                            <li><a href="#" class="twitter"><i class="fa fa-twitter"></i> Sign in With Twitter</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </x-app-layout>