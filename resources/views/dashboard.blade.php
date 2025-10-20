<x-app-layout>
    <x-slot name="title">
        Dashboard
    </x-slot>

    <section class="normal-breadcrumb set-bg" data-setbg="{{ asset('img/normal-breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="normal__breadcrumb__text">
                        <h2>Your Dashboard</h2>
                        <p>Welcome back, {{ Auth::user()->name }}!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="login spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="login__form" style="text-align: center; background: rgba(255, 255, 255, 0.05); padding: 30px; border-radius: 10px;">
                        <h3 style="color: white; border-bottom: none; margin-bottom: 20px;">You're logged in!</h3>
                        <p style="color: #b7b7b7;">Feel free to browse our categories or check out the latest blog posts.</p>
                        <a href="{{ route('categories') }}" class="primary-btn" style="margin-top: 30px;">Browse Categories</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </x-app-layout>