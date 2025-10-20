<header class="header">
    <div class="container">
        <div class="row">
            <div class="col-lg-2">
                <div class="header__logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="">
                    </a>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="header__nav">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li><a href="{{ route('home') }}">Homepage</a></li>
                            <li><a href="{{ route('categories') }}">Categories</a></li>
                            <li><a href="{{ route('blog') }}">Our Blog</a></li>

                            {{-- INICIO DEL MENÚ DE ADMIN --}}
                            @auth
                                @if(Auth::user()->is_admin)
                                    <li><a href="#">Admin <span class="arrow_carrot-down"></span></a>
                                        <ul class="dropdown">
                                            <li><a href="#">Gestionar Usuarios</a></li>
                                            <li><a href="#">Gestionar Animes</a></li>
                                        </ul>
                                    </li>
                                @endif
                            @endauth
                            {{-- FIN DEL MENÚ DE ADMIN --}}

                        </ul>
                    </nav>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="header__right">
                    <a href="#" class="search-switch"><span class="icon_search"></span></a>
                    @auth
                        {{-- Menú de perfil para usuarios logueados --}}
                        <div class="header__menu d-inline-block">
                             <ul>
                                <li><a href="#"><span class="icon_profile"></span> {{ Auth::user()->name }} <span class="arrow_carrot-down"></span></a>
                                    <ul class="dropdown">
                                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                        <li><a href="{{ route('profile.edit') }}">Profile Settings</a></li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                                    Logout
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    @else
                        {{-- Enlace de login para invitados --}}
                        <a href="{{ route('login') }}"><span class="icon_profile"></span></a>
                    @endauth
                </div>
            </div>
        </div>
        <div id="mobile-menu-wrap"></div>
    </div>
</header>