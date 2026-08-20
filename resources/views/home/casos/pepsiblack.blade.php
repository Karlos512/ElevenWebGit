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
                PEPSI
            </h1>

            <h3 class="case-detail-subtitle fw-bold mb-3">
                Pepsi Black
            </h3>

            <div class="case-tags font-mono text-orange mb-4 extra-small">
                Social Media · Content Strategy · Live Content · Brand Experience
            </div>

        </div>

    </div>


    <!-- BLOQUE INFORMATIVO: 2 COLUMNAS -->
    <div class="row mb-5 pb-md-4">

        <!-- COLUMNA IZQUIERDA -->
        <div class="col-12 col-md-6 pe-md-4 mb-4 mb-md-0">

            <p class="case-text-short text-gray mb-4">
                Las audiencias ya no distinguen entre una campaña y una <br>
                experiencia. Las marcas más relevantes son aquellas que logran <br>
                formar parte de la conversación mientras la cultura está <br>
                sucediendo.
            </p>

            <p class="case-text-short text-gray mb-0">
                Con Pepsi Black, el reto consistía en fortalecer la conexión de la <br>
                marca con las nuevas generaciones mediante una estrategia <br>
                capaz de integrarse de forma natural en los espacios donde viven <br> 
                sus principales intereses: la música, el entretenimiento y los <br>
                eventos en vivo.
            </p>

        </div>


        <!-- COLUMNA DERECHA -->
        <div class="col-12 col-md-6 ps-md-4">

            <p class="case-text-long text-gray mb-4">
                Desarrollamos la estrategia creativa y de contenidos para social media, <br>
                complementada con producción en sitio durante festivales y activaciones. El <br>
                proyecto incluyó un video hero, cápsulas para redes sociales, entrevistas con <br>
                asistentes, contenido lifestyle, fotografía y formatos verticales diseñados para <br>
                extender la presencia de la marca más allá del evento.
            </p>

            <p class="case-text-long text-gray mb-4">
                Mediante contenido generado en tiempo real y formatos nativos para redes <br>
                sociales, ampliamos el alcance de cada activación y trasladamos la energía <br>
                de la experiencia a los canales digitales de Pepsi Black.
            </p>

            <p class="case-text-long text-gray mb-4">
                Cada evento se convirtió en una oportunidad para generar contenido <br>
                relevante, mantener viva la conversación y fortalecer la presencia de la marca <br>
                dentro de los espacios donde su audiencia ya estaba participando.
            </p>

        </div>

    </div>


</div>

    
    
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


