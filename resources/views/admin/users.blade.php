<x-app-layout>
    <x-slot name="title">
        Manage Users
    </x-slot>

    <section class="normal-breadcrumb set-bg" data-setbg="{{ asset('img/normal-breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="normal__breadcrumb__text">
                        <h2>Manage Users</h2>
                        <p>Admin Panel</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="login spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="login__form" style="background: rgba(255, 255, 255, 0.05);">
                        <h3 style="color: white;">Lista de Usuarios</h3>
                        {{-- Aquí iría la tabla con los usuarios --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>