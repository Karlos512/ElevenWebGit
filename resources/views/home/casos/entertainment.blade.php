@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <<!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="{{ asset('images/casos/casos.png') }}" alt="PEPSI LEGACY Caso de Éxito" class="case-hero-img">
    </div>

    <div class="container max-w-7xl mx-auto px-3 px-md-4">

    <!-- ENCABEZADO -->
    <div class="row mt-5 pt-md-4">

        <div class="col-12">

            <!-- Badge pill con borde --> 
            <div class="mb-4"> 
                <span class="tag-pill font-mono extra-small text-orange"> TAG_ Brand Strategy & Creative Platforms </span> 
            </div>

            <h1 class="case-detail-title text-uppercase fw-black mb-3">
                Entertainment<br> 
                Marketing
            </h1>

            <h3 class="case-detail-subtitle fw-bold mb-3">
                Disney · Netflix · Prime Video · HBO
            </h3>

            <div class="case-tags font-mono text-orange mb-4 extra-small">
                Key Art · Photography · EPK · Marketing Assets · Entertainment Marketing
            </div>

        </div>

    </div>


    <!-- BLOQUE INFORMATIVO: 2 COLUMNAS -->
    <div class="row mb-5 pb-md-4">

        <!-- COLUMNA IZQUIERDA -->
        <div class="col-12 col-md-6 pe-md-4 mb-4 mb-md-0">

            <p class="case-text-short text-gray mb-4">
                Durante más de cuatro años hemos colaborado con estudios y <br>
                plataformas de entretenimiento desarrollando materiales <br>
                creativos para el lanzamiento de películas, series y producciones <br> 
                originales.
            </p>

            <p class="case-text-short text-gray mb-0">
                Nuestro trabajo abarca desde el desarrollo de key art, identidad <br>
                visual, EPKs y fotografía promocional hasta materiales para prensa, <br>
                activos digitales y contenidos para redes sociales, adaptando <br>
                cada pieza a los distintos formatos y ventanas de comunicación <br>
                que requiere una producción.
            </p>

        </div>


        <!-- COLUMNA DERECHA -->
        <div class="col-12 col-md-6 ps-md-4">

            <p class="case-text-long text-gray mb-4">
                Trabajar con marcas globales como Disney, Netflix, Prime Video y HBO nos ha <br>
                permitido desarrollar procesos creativos bajo altos estándares de calidad, <br>
                confidencialidad y velocidad de ejecución, entendiendo que cada activo <br>
                forma parte de la construcción de una historia antes de llegar a su audiencia.
            </p>

        </div>

    </div>


</div>

    
    
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


