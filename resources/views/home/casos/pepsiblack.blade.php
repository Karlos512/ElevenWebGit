@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/entertainmentbanner.png') }}"
             alt="Entertainment Caso de Éxito"
             class="case-hero-img w-100">



        <!-- CONTENIDO SOBRE EL HERO -->
        <div class="position-absolute"
             style="
                left: 9%;
                bottom: 20%;
                max-width: 600px;
             ">

            <!-- TAG -->
            <div class="mb-3">
                <span class="tag-pill font-mono extra-small text-orange"
                      style="
                        background:#fff;
                        color:#111;
                        padding:7px 14px;
                        border-radius:30px;
                        border: none;
                        display:inline-block;
                      ">
                     TAG_Premium Content & Audiovisual Production
                </span>
            </div>

            <!-- TÍTULO -->
            <h1 class="case-detail-title text-uppercase fw-black mb-0"
                style="
                    color:#fff;
                    font-size:clamp(3.5rem, 7vw, 6rem);
                    line-height:.85;
                ">
                PEPSI
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Pepsi Black
            </h3>

            <!-- TAGS -->
            <div class="font-mono text-orange extra-small"
                 style="
                    background:#FF4A00;
                    color:#fff !important;
                    display:inline-block;
                    padding:7px 14px;
                    border-radius:30px;
                 ">
                 Social Media · Content Strategy · Live Content · Brand Experience
            </div>

        </div>

    </div>


    <!-- =========================================================
         CONTENIDO PRINCIPAL
    ========================================================== -->
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- =====================================================
             BLOQUE INTRODUCTORIO
        ====================================================== -->
        <div class="row my-5 py-md-4 gx-md-5">

            <!-- COLUMNA IZQUIERDA -->
            <div class="col-12 col-md-5 mb-5 mb-md-0">

                <p class="case-text-long mb-0"
                   style="
                        font-size:clamp(1.5rem, 2.3vw, 2.35rem);
                        line-height:1.02;
                   ">
                   Con <strong>Pepsi Black</strong>, el reto consistía 
                   en fortalecer la conexión de la 
                   marca con las nuevas 
                   generaciones mediante una 
                   estrategia capaz de integrarse 
                   de forma natural en los espacios 
                   donde viven sus principales 
                   intereses: la música, el 
                   entretenimiento y los eventos en 
                   vivo.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                   Desarrollamos la estrategia creativa y de contenidos para 
                   social media, complementada con producción en sitio durante 
                   festivales y activaciones. El proyecto incluyó un video hero, 
                   cápsulas para redes sociales, entrevistas con asistentes, 
                   contenido lifestyle, fotografía y formatos verticales diseñados 
                   para extender la presencia de la marca más allá del evento.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                     Mediante contenido generado en tiempo real y formatos 
                    nativos para redes sociales, ampliamos el alcance de cada 
                    activación y trasladamos la energía de la experiencia a los 
                    canales digitales de Pepsi Black.
                </p>
            </div>

        </div>


        <!-- =====================================================
             RESULTADOS
        ====================================================== -->
        <div class="row justify-content-center my-5">

            <div class="col-12 col-md-11">

                <div class="rounded-5 p-4 p-md-5"
                     style="
                        background:#242424;
                     ">

                    <!-- ENCABEZADO RESULTADOS -->
                    <div class="mb-4"
                         style="
                            background:#fff;
                            color:#111;
                            border-radius:50px;
                            width:fit-content;
                            min-width:305px;
                            padding:8px 10px 8px 35px;
                            display:flex;
                            align-items:center;
                            justify-content:space-between;
                            gap:30px;
                         ">

                        <span class="font-mono"
                              style="
                                font-size:1rem;
                                letter-spacing:3px;
                              ">
                            RESULTADOS
                        </span>

                        <span style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:#000;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:#FF4A00;
                            font-size:25px;
                            line-height:1;
                         ">
                            &#x2198;&#xFE0E;
                        </span>

                    </div>

                    <!-- TEXTO RESULTADOS -->
                    <p class="mb-0"
                       style="
                            font-size:clamp(1.2rem, 2vw, 1.7rem);
                            line-height:1.35;
                       ">
                       Cada evento se convirtió en una oportunidad para generar contenido 
                       relevante, mantener viva la conversación y fortalecer la presencia de la 
                       marca dentro de los espacios donde su audiencia ya estaba participando.
                    </p>

                </div>

            </div>

        </div>

        <!-- 4. SECCIÓN DE VIDEO PRINCIPAL (TARJETA REDONDEADA) -->
        <div class="case-video-wrapper mt-5 mb-4">
            <video autoplay muted loop playsinline class="case-video-content">
                <source src="{{ asset('images/casos/videos/PEPSI LEGACY (1).mp4') }}" type="video/mp4">
                Tu navegador no soporta el reproductor de video.
            </video>
        </div>

        <!--Videos-->
        <div class="row g-3 g-md-4 my-4">

            <!-- VIDEO 1 -->
            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100"
                    style="border-radius: 24px; overflow: hidden;">

                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        class="case-card-img w-100 h-100"
                    >
                        <source
                            src="{{ asset('images/casos/videos/Crash-versionFinal.mp4') }}"
                            type="video/mp4"
                        >
                        Tu navegador no soporta el reproductor de video.
                    </video>

                </div>
            </div>


            <!-- VIDEO 2 -->
            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100"
                    style="border-radius: 24px; overflow: hidden;">

                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        class="case-card-img w-100 h-100"
                    >
                        <source
                            src="{{ asset('images/casos/videos/Lata80s_Facebook.mp4') }}"
                            type="video/mp4"
                        >
                        Tu navegador no soporta el reproductor de video.
                    </video>

                </div>
            </div>


            <!-- VIDEO 3 -->
            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100"
                    style="border-radius: 24px; overflow: hidden;">

                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        class="case-card-img w-100 h-100"
                    >
                        <source
                            src="{{ asset('images/casos/videos/PP_Starwars_Final (1).mp4') }}"
                            type="video/mp4"
                        >
                        Tu navegador no soporta el reproductor de video.
                    </video>

                </div>
            </div>

        </div>

    
    
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


