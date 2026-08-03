<header class="bg-gradient-to-b from-[#fff] to-[#fff]">

    {{-- <nav class="navbar">
        <a href="{{ route('home') }}">
            <img src="{{asset('images/home/logo3.png')}}" alt="" id="logo-nav">
        </a>

        <input type="checkbox" name="menu-toggle" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </label>

        @if (Route::currentRouteName() == "home")
        <ul class="nav-links">
            <li></li>
            <li></li>
            <li></li>
            <li><a href="#about">ABOUT US</a></li>
            <li><a href="{{ route('team-eleven') }}">TEAM</a></li>
            <li><a href="{{ route('services-eleven') }}">SERVICIOS</a></li>
            <li><a href="{{ route('clientes-eleven') }}">CASOS DE ÉXITO</a></li>
            <li><a href="{{ route('blog-eleven')}} ">BLOG/NEWS</a></li>
            <li><a href="#contact-section">CONTACTO</a></li>


            @if(app()->getLocale() == 'en')
                <li><a href="\lang\en" style="color:darkorange">EN</a></li>
                <li><a href="\lang\es">ES</a></li>
            @else
                <li><a href="\lang\en">EN</a></li>
                <li><a href="\lang\es" style="color:darkorange">ES</a></li>
            @endif

        </ul>
        @endif

        @if ((Route::currentRouteName() != "home" || Route::currentRouteName() != "login") && !Auth::guest())
        <ul class="nav-links">
            <li><a href="{{ route("nuevo-post") }}">Nuevo Articulo</a></li>
            <li><a href="{{ route("lista-post") }}">Blogs/News</a></li>
            <li><a href="{{ route("nuevo-miembro") }}">Nuevo Miembro</a></li>
            <li><a href="{{ route("lista-miembros") }}">Miembros</a></li>
            <li><a href="{{ route("logout") }}">Logout</a></li>
        </ul>
        @endif

         @if ((Route::currentRouteName() != "home" || Route::currentRouteName() != "login") && Auth::guest())
        <ul class="nav-links">
            <li></li>
            <li></li>
            <li></li>
            <li><a href="{{route('home')}}#about">ABOUT US</a></li>
            <li><a href="{{ route('team-eleven') }}">TEAM</a></li>
            <li><a href="{{ route('services-eleven') }}">SERVICIOS</a></li>
            <li><a href="{{ route('clientes-eleven') }}">CASOS DE ÉXITO</a></li>
            <li><a href="{{route('blog-eleven')}}">BLOG/NEWS</a></li>
            <li><a href="{{route('home')}}#contact-section">CONTACTO</a></li>
            @if(app()->getLocale() == 'en')
                <li><a href="\lang\en" style="color:darkorange">EN</a></li>
                <li><a href="\lang\es">ES</a></li>
            @else
                <li><a href="\lang\en">EN</a></li>
                <li><a href="\lang\es" style="color:darkorange">ES</a></li>
            @endif
        </ul>
        @endif

    </nav> --}}



    <nav class="navbar">
        <div class="logo">
            <a href="/">
                <img src="{{asset('images/home/logo3.png')}}" alt="" id="logo-nav">
            </a>
        </div>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">&#9776;</label>

        {{-- --------- --}}

        @if (Route::currentRouteName() == "home")
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">@php echo __('navbar.item-1') @endphp</a></li>
            {{-- <li><a href="{{route('home')}}#about">ABOUT US</a></li> --}}
            <li><a href="{{ route('team-eleven') }}">@php echo __('navbar.item-2') @endphp</a></li>
            <li><a href="{{ route('services-eleven') }}">@php echo __('navbar.item-3') @endphp</a></li>
            <li><a href="{{ route('clientes-eleven') }}">@php echo __('navbar.item-4') @endphp</a></li>
            <li><a href="{{route('blog-eleven')}}">@php echo __('navbar.item-5') @endphp</a></li>
            <li><a href="{{route('home')}}#contact-section">@php echo __('navbar.item-6') @endphp</a></li>

            {{-- <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">
                    🌐 {{ strtoupper(app()->getLocale()) }} ▾
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('lang/es') }}">🇲🇽 @php echo __('navbar.lg-1') @endphp</a>
                    <a href="{{ url('lang/en') }}">🇺🇸 @php echo __('navbar.lg-2') @endphp</a>
                    <a href="{{ url('lang/pt') }}">🇵🇹 @php echo __('navbar.lg-3') @endphp</a>
                </div>
            </li> --}}
        </ul>
        {{-- @endif --}}

        @elseif ((Route::currentRouteName() != "home" || Route::currentRouteName() != "login") && !Auth::guest())
        <ul class="nav-links">
            <li><a href="{{ route("nuevo-post") }}">Nuevo Articulo</a></li>
            <li><a href="{{ route("lista-post") }}">Blogs/News</a></li>
            <li><a href="{{ route("nuevo-miembro") }}">Nuevo Miembro</a></li>
            <li><a href="{{ route("lista-miembros") }}">Miembros</a></li>
            <li><a href="{{ route("logout") }}">Logout</a></li>
        </ul>
        {{-- @endif --}}

         @elseif ((Route::currentRouteName() != "home" || Route::currentRouteName() != "login") && Auth::guest())
         <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">@php echo __('navbar.item-1') @endphp</a></li>
            <li><a href="{{ route('team-eleven') }}">@php echo __('navbar.item-2') @endphp</a></li>
            <li><a href="{{ route('services-eleven') }}">@php echo __('navbar.item-3') @endphp</a></li>
            <li><a href="{{ route('clientes-eleven') }}">@php echo __('navbar.item-4') @endphp</a></li>
            <li><a href="{{route('blog-eleven')}}">@php echo __('navbar.item-5') @endphp</a></li>
            <li><a href="{{route('home')}}#contact-section">@php echo __('navbar.item-6') @endphp</a></li>

            {{-- <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">
                    🌐 {{ strtoupper(app()->getLocale()) }} ▾
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('lang/es') }}">🇲🇽 @php echo __('navbar.lg-1') @endphp</a>
                    <a href="{{ url('lang/en') }}">🇺🇸 @php echo __('navbar.lg-2') @endphp</a>
                    <a href="{{ url('lang/pt') }}">🇵🇹 @php echo __('navbar.lg-3') @endphp</a>
                </div>
            </li> --}}
        </ul>
        @endif

        {{-- --------- --}}

        {{-- <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->is('/') ? 'active' : '' }}">ABOUT US</a></li>
            <li><a href="{{ route('team-eleven') }}">TEAM</a></li>
            <li><a href="{{ route('services-eleven') }}">SERVICIOS</a></li>
            <li><a href="{{ route('clientes-eleven') }}">CASOS DE ÉXITO</a></li>
            <li><a href="{{route('blog-eleven')}}">BLOG/NEWS</a></li>
            <li><a href="{{route('home')}}#contact-section">CONTACTO</a></li>

            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">
                    🌐 {{ strtoupper(app()->getLocale()) }} ▾
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('lang/es') }}">🇲🇽 Español</a>
                    <a href="{{ url('lang/en') }}">🇺🇸 English</a>
                </div>
            </li>
        </ul> --}}
    </nav>

    {{-- -------------------------------------------------------- --}}
    {{-- <nav class="navbar">
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{asset('images/home/logo3.png')}}" alt="" id="logo-nav">
            </a>
        </div>

        <input type="checkbox" id="click">
        <label for="click" class="menu-btn">
            <i class="icon-menu">☰</i>
        </label>

        <ul>
            <li><a href="{{route('home')}}#about">ABOUT US</a></li>
            <li><a href="{{ route('team-eleven') }}">TEAM</a></li>
            <li><a href="{{ route('services-eleven') }}">SERVICIOS</a></li>
            <li><a href="{{ route('clientes-eleven') }}">CASOS DE ÉXITO</a></li>
            <li><a href="{{route('blog-eleven')}}">BLOG/NEWS</a></li>
            <li><a href="{{route('home')}}#contact-section">CONTACTO</a></li>

            <li class="dropdown lang-selector">
                <a href="#">🌐 {{ strtoupper(app()->getLocale()) }} ▾</a>
                <ul class="submenu">
                        <li><a href="\lang\es">ES</a></li>
                        <li><a href="\lang\en">EN</a></li>
                </ul>
            </li>
        </ul>
    </nav> --}}
    {{-- -------------------------------------------------------- --}}


  </header>
