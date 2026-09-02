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
                    TAG_Entertainment & Campaign Arts
                </span>
            </div>

            <!-- TÍTULO -->
            <h1 class="case-detail-title text-uppercase fw-black mb-0"
                style="
                    color:#fff;
                    font-size:clamp(3.5rem, 7vw, 6rem);
                    line-height:.85;
                ">
                Entertainment Marketing
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                BTF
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
                Key Art · Photography · EPK · Marketing Assets · Creative Production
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
                    <strong>Durante más de cuatro años hemos 
                        colaborado con estudios y plataformas de 
                        entretenimiento desarrollando materiales 
                        creativos para el lanzamiento de 
                        películas, series y producciones
                        originales.</strong>
                    
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                   Nuestro trabajo abarca desde el desarrollo de key art, 
                   identidad visual, EPKs y fotografía promocional hasta 
                   materiales para prensa, activos digitales y contenidos para 
                   redes sociales, adaptando cada pieza a los distintos formatos y 
                   ventanas de comunicación que requiere una producción.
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
                        Trabajar con marcas globales como Disney, Netflix, Prime Video y HBO nos ha 
                        permitido desarrollar procesos creativos bajo altos estándares de calidad, 
                        confidencialidad y velocidad de ejecución, entendiendo que cada activo 
                        forma parte de la construcción de una historia antes de llegar a su audiencia.
                    </p>

                </div>

            </div>

        </div>

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/LEX_KA_LOGO-CENTRO 1.png') }}" alt="La Exorcista" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- Bloque de fory cards-->
       <!-- 4. GRID DE CHARACTER BANNERS (2 COLUMNAS) -->
        <div class="row g-3 g-md-4 my-4">
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/Un-Viaje-al-Corazón-Ventana-Vertical_4-5 1.png') }}" alt="Un Viaje al Corazón" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/PREVIEW de WAN_TEAS_LYRS_Final Lennyn 1.png') }}" alt="Welcome al Norte" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/2B-AF-TEASER-VERT-70X90 1.png') }}" alt="Como Matar a Mamá" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/SOY_TU_FAN_KEYART 4.png') }}" alt="Soy Tu Fan" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
        </div>



    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


