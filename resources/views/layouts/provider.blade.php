<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('partials.head')

<body class="">
    {{-- @auth --}}
    @if (Route::currentRouteName() != "login")
    @include('partials.navbar')
    @endif
    {{-- @endauth --}}

    <main class="">
        <div class="scroll-smooth">
            @yield('content')

        </div>
    </main>

    @if (Route::currentRouteName() == "/" || Route::currentRouteName() == "home" || Route::currentRouteName() == "Home" || Auth::guest())
        @include('partials.footer')
    @endif
    @include('partials.scripts')
</body>
</html>
 {{-- @if(Route::currentRouteName() == "home" || Route::currentRouteName() == "gracias")
            @if ($pixeles)
                @if ($pixeles->pixel_header_form)
                    @php
                    echo $pixeles->pixel_header_form;
                    @endphp
                @endif

                @if ($pixeles->pixel_header_gracias)
                    @php
                    echo $pixeles->pixel_header_gracias;
                    @endphp
                @endif
            @endif
        @endif --}}
