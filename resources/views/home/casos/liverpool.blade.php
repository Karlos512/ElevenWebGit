@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/liverpoolbanner.png') }}"
             alt="Liverpool Caso de Éxito"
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
                    TAG_ Brand Strategy & Creative Platforms
                </span>
            </div>

            <!-- TÍTULO -->
            <h1 class="case-detail-title text-uppercase fw-black mb-0"
                style="
                    color:#fff;
                    font-size:clamp(3.5rem, 7vw, 6rem);
                    line-height:.85;
                ">
                LIVERPOOL
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Cliente Consentido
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
                Campaign Strategy · Motion Design · Customer Experience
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
                    Con el lanzamiento de <strong>Cliente <br>
                    Consentido</strong>, Liverpool buscaba
                    presentar una propuesta de
                    beneficios personalizada
                    mediante una comunicación
                    capaz de simplificar un
                    programa complejo y hacerlo
                    relevante para millones de
                    clientes.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Los mejores programas de lealtad no se distinguen por la <br>
                    cantidad de beneficios que ofrecen, sino por la facilidad con la <br>
                    que las personas comprenden el valor de formar parte de ellos.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    A partir de este reto, diseñamos la estrategia creativa de <br>
                    lanzamiento y construimos un sistema de comunicación <br>
                    basado en piezas audiovisuales y motion design, concebidas <br>
                    para simplificar la experiencia del programa sin perder <br>
                    profundidad. Cada contenido fue diseñado para acompañar al <br>
                    usuario en el descubrimiento de los beneficios, resolver dudas <br>
                    de forma visual y convertir información compleja en mensajes <br>
                    claros, útiles y memorables.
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
                        La campaña convirtió un programa de lealtad robusto en una experiencia <br>
                        de comunicación clara, accesible y consistente, fortaleciendo el vínculo <br>
                        entre Liverpool y sus clientes desde el primer punto de contacto.
                    </p>

                </div>

            </div>

        </div>

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/visualiza3.png') }}" alt="Cliente Consentido" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- Bloque de 3 cards-->
         <!-- 4. GRID DE CHARACTER BANNERS (3 COLUMNAS) -->
        <div class="row g-3 g-md-4 my-4">

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-1- 1.png') }}"
                        alt="Ana Claudia Talancón es Charly"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-2- 1.png') }}"
                        alt="Martín Altomaro es Nico"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-3- 1.png') }}"
                        alt="Soy Tu Fan - Personaje"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

        </div>



    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


