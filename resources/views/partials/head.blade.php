<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Eleven</title>
    <link rel="shortcut icon" href="{{ asset('images/home/mini.png') }}" />
    <meta name="description" content="Eleven®">

    <!-- og tags Facebook -->
    <meta property="og:title" content="Eleven">
    <meta property="og:description" content="Eleven">
    <meta property="og:type" content="website">
    {{-- <meta property="og:url" content="https://sabritas.com.mx/ir">
    <meta property="og:image" content="https://sabritas.com.mx/ir/images/logo_pepsico.png">
    <meta property="og:site_name" content="PEPSICO"> --}}
    <link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-nav.css') }}" rel="stylesheet">
    <link href="{{ asset('css/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/jquery-ui.structure.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/jquery-ui.theme.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/hide.css') }}" rel="stylesheet">

    {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" /> --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @auth
    <link href="{{ asset('css/nav.css') }}" rel="stylesheet">
    <link href="{{ asset('css/formadmin.css') }}" rel="stylesheet">
    @endauth

    @if (Auth::guest())

    {{-- --}}

    @else
    <link href="{{ asset('css/formuser.css') }}" rel="stylesheet">
        {{--  --}}
    @endif
    <link href="{{ asset('css/newStyles.css') }}" rel="stylesheet">

    <link href="{{ asset('css/modal.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/form-elements.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.min.css') }}" />
    <link href="{{ asset('css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('css/owl.theme.default.min.css') }}" rel="stylesheet">


</head>
