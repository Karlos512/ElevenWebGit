@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    @include('home.casos.banner', [
        'img'      =>  asset('images/casos/ricitosbanner.png'),
        'tag'      => 'TAG_Social Media & Brand Content',
        'client'   => 'RICITOS DE ORO',
        'title'    => 'Estrategia de Social Media y Producción de Contenido',
        'category' => 'Brand Content · Social Media · Art Direction'
    ])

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
                  Desde 2023, Eleven acompaña la evolución digital de <strong>Ricitos de Oro</strong> construyendo una estrategia de contenido capaz de evolucionar junto con las necesidades de madres, padres y nuevas plataformas.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    La estrategia ha evolucionado de forma constante para <br>
                    responder a los cambios de las plataformas y de la audiencia, <br>
                    combinando contenido orgánico, campañas de pauta y <br>
                    coberturas especiales que permiten mantener vigente la <br>
                    conversación alrededor de la marca sin perder cercanía ni <br>
                    consistencia.
                </p>

            </div>

        </div>

        <!-- =========================================================
            RESULTADOS
        ========================================================== -->
        <div class="row g-4 my-5">

            <!-- RESULTADO 1 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background: linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3" style="font-size: clamp(2rem, 3vw, 2.7rem); line-height: .95;">
                        Crecimiento
                        de 123% en
                        Instagram,
                    </h3>

                    <p class="mb-0"
                        style="
                            font-size: clamp(1.25rem, 2vw, 1.7rem);
                            line-height: 1.12;
                        ">
                        pasando de <strong>11,477 a 25,594 seguidores</strong> entre 2023 y 2025.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 2 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3" style="font-size: clamp(2rem, 3vw, 2.7rem); line-height:.95;">
                        30,073 seguidores en TikTok,
                    </h3>

                    <p class="mb-0" style=" font-size:clamp(1.25rem, 2vw, 1.7rem); line-height:1.12;">
                        con un crecimiento de <strong>162%</strong> durante 2025.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 3 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        2.26 millones de reproducciones en TikTok,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:1.25rem;
                            line-height:1.12;
                    ">
                        consolidándolo como uno de los principales motores de descubrimiento de la marca.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 4 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <p class="mb-0"
                    style="
                            font-size:1.8rem;
                            line-height:1.12;
                    ">
                        Incrementos en alcance, interacción y reconocimiento de marca mediante una estrategia sostenida en las plataformas con mayor potencial de crecimiento.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 5 / CONCLUSIÓN -->
            <div class="col-12 col-md-8">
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


                    <!-- TEXTO FINAL -->
                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.65rem);
                            line-height:1.12;
                    ">
                        Más que gestionar canales digitales, construimos una estrategia de comunicación que ha evolucionado junto con la marca, fortaleciendo su relevancia y la relación con su comunidad a lo largo del tiempo.
                    </p>

                </div>
            </div>

        </div>

        {{-- ----------------------------------- --}}

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/RICITOSDEORO.png') }}" alt="Ricitos de Oro" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- GALERÍA DE CONTENIDOS -->
        <div class="container max-w-7xl mx-auto px-3 px-md-4">

            <div class="row g-2 g-md-3 my-4">

                <!-- IMAGEN 1 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/RDO_4X5_3 1.png') }}"
                            alt="Ricitos de Oro - Vacaciones"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>


                <!-- IMAGEN 2 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/RDO_4X5_JUNIO_1 1.png') }}"
                            alt="Ricitos de Oro - ¿Qué está comiendo?"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>


                <!-- IMAGEN 3 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/RDO_4X5_JUNIO_3 1.png') }}"
                            alt="Ricitos de Oro - Jugar nunca pasa de moda"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>


                <!-- IMAGEN 4 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/IG_1350x1080_5 1.png') }}"
                            alt="Ricitos de Oro - Protección"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>


                <!-- IMAGEN 5 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/IG_1350x1080_2 1.png') }}"
                            alt="Ricitos de Oro - Alimentación"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>


                <!-- IMAGEN 6 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/IG_1350x1080_6 1.png') }}"
                            alt="Ricitos de Oro - Línea Bio Pure"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>

            </div>

        </div>

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/MG_TREBEL_HORIZONTAL_1 1.png') }}" alt="Ricitos de Oro" class="case-card-img" loading="lazy" decoding="async">
        </div>


    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


