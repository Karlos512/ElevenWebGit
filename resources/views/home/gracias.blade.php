@extends('layouts.provider')

@section('content')

<style>
     body{
        background-color: {{$formulario->color_pagina}};
    }
    footer{
        /* position: absolute; */
        position: static;
    }
    #agradecimiento{
        font-size: 3rem !important;
        color: {{$formulario->color_titulo}} !important;
    }
    #texto{
        font-weight: bold;
        font-size: 1.5rem !important;
        color: {{$formulario->color_txt}} !important;
    }

    .card-footer, .card-header{
        border-top: none !important;
        border-bottom: none !important;
    }

    .card-header{
        background-color: transparent;
    }
    /*  */
</style>

@if ($pixeles)
@php
 echo $pixeles->pixel_body_gracias;
@endphp
@endif

<center><div class="card col-6 mt-5" style="background-color: {{ $formulario->color_formulario }};">

    <div class="card-header text-center">
       <center>
        <img src="{{asset('storage/logosmarcas')}}/{{$formulario->logo_marca}}" alt="{{$formulario->logo_marca}}" width="25%">
        </center>
    </div>

    <div class="card-body">
        <h1 id="agradecimiento">{{$formulario->titulo_agradecimiento}}</h1>
        <p id="texto" class="mt-5">{{$formulario->mensaje_agradecimiento}}</p>
    </div>

</div></center>

<div class="p-5 text-center">

</div>


@endsection
