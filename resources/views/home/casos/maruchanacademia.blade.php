
@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

<!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/maruchanacademiabanner.png') }}"
             alt="Maruchan Academia Caso de Éxito"
             class="case-hero-img w-100">

     

        <!-- CONTENIDO SOBRE EL HERO -->
        <div class="position-absolute"
             style="
                left: 9%;
                bottom: 20%;
                max-width: 1400px;
             ">

            <!-- TAG -->
            <div class="mb-3">
                <span class="tag-pill font-mono extra-small text-orange"
                      style="
                        background:#fff;
                        color:#fff;
                        padding:7px 14px;
                        border-radius:30px;
                        border: none;
                        display:inline-block;
                      ">
                    TAG_Influencer Marketing & Community Building
                </span>
            </div>

            <!-- TÍTULO -->
            <h1 class="case-detail-title text-uppercase fw-black mb-0"
                style="
                    color:#fff;
                    font-size:clamp(3.5rem, 7vw, 6rem);
                    line-height:.85;
                ">
                MARUCHAN
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Academia del Antojo 2025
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
                 Influencer Strategy · Social Media · Youth Engagement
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
                   <strong>Con Academia del Antojo 2025, Maruchan</strong> 
                   buscaba acercarse al público universitario 
                   mediante una dinámica que combinaba 
                   entretenimiento, participación y 
                   recompensas reales. El reto consistía en 
                   convertir una promoción digital en una 
                   experiencia capaz de despertar interés y 
                   motivar la interacción desde los formatos 
                   propios de cada plataforma.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Desarrollamos una estrategia de Influencer Marketing centrada 
                    en TikTok, seleccionando perfiles con una conexión genuina 
                    con la comunidad estudiantil: Insulini, Poli Padilla y Daniela 
                    GMR. Con solo <strong>seis piezas de contenido</strong>, los creadores 
                    integraron la dinámica de forma orgánica, favoreciendo una 
                    mayor afinidad con la marca.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    La iniciativa se complementó con una pauta orientada a 
                    ampliar el alcance y dirigir tráfico hacia la convocatoria, 
                    combinando contenido nativo y amplificación para maximizar 
                    los resultados sin incrementar el volumen de publicaciones.
                </p>

            </div>

        </div>


        <!-- =========================================================
            RESULTADOS
        ========================================================== -->
        <div class="row g-4 my-5">

            <!-- RESULTADO 1 -->
            <div class="col-12 col-md-4">
                <div class="h-100 rounded-5 p-4 p-md-5 d-flex align-items-center"
                    style="
                        background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);
                        min-height:390px;
                    ">

                    <div style="width:100%;">
                        <h3 class="fw-bold mb-3"
                            style="
                                font-size:clamp(2rem, 3vw, 2.7rem);
                                line-height:.95;
                            ">
                            7.8 millones de reproducciones
                        </h3>

                        <p class="mb-0"
                        style="
                                font-size:clamp(1.25rem, 2vw, 1.7rem);
                                line-height:1.12;
                        ">
                        entre contenido orgánico y pauta.
                        </p>
                    </div>

                </div>
            </div>


            <!-- RESULTADO 2 -->
            <div class="col-12 col-md-4">
                <div class="h-100 rounded-5 p-4 p-md-5 d-flex align-items-center"
                    style="
                        background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);
                        min-height:390px;
                    ">

                    <div style="width:100%;">
                        <h3 class="fw-bold mb-3"
                            style="
                                font-size:clamp(2rem, 3vw, 2.4rem);
                                line-height:.95;
                            ">
                            Más de 1 millón de interacciones,
                        </h3>

                        <p class="mb-0"
                        style="
                                font-size:clamp(1.25rem, 2vw, 1.7rem);
                                line-height:1.12;
                        ">
                        con un Engagement Rate promedio de 13%.
                        </p>
                    </div>


                </div>
            </div>


            <!-- RESULTADO 3 -->
            <div class="col-12 col-md-4">
                <div class="h-100 rounded-5 p-4 p-md-5"
                    style="
                        background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);
                        min-height:390px;
                    ">

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        281,841 clics
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    generados a través de la estrategia de pauta con influencers.
                    </p>

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        CPV de $0.04,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    optimizando la inversión de la campaña.
                    </p>

                </div>
            </div>

        <!-- RESULTADO 4 -->
            <div class="col-12 col-md-4">
                <div class="h-100 rounded-5 p-4 p-md-5"
                    style="
                        background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);
                        min-height:390px;
                    ">

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        <strong>Frente a la edición 2024, la campaña logró:</strong>
                    </p>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.4rem);
                            line-height:1.12;
                    ">
                    <strong>+1,515.5%</strong> en visualizaciones.<br>
                    <strong>+866.3%</strong> en interacciones.<br>
                    Los resultados se alcanzaron con <strong>50% menos publicaciones</strong> (6 vs. 12), demostrando una estrategia enfocada en contenido de mayor impacto y eficiencia.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 5 / CONCLUSIÓN -->
            <div class="col-12 col-md-8">
                <div class="h-100 rounded-5 p-4 p-md-5"
                    style="
                        background:#242424;
                        min-height:390px;
                    ">

                    <!-- BOTÓN / ETIQUETA -->
                    <div class="mb-4"
                        style="
                            background:#fff;
                            color:#111;
                            border-radius:50px;
                            width:fit-content;
                            min-width:395px;
                            padding:8px 10px 8px 45px;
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
                            width:48px;
                            height:48px;
                            border-radius:50%;
                            background:#000;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:#FF4A00;
                            font-size:28px;
                            line-height:1;
                        ">
                            &#x2198;&#xFE0E;
                        </span>

                    </div>


                    <!-- TEXTO FINAL -->
                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.65rem);
                            line-height:1.;
                    ">
                    Academia del Antojo 2025 confirmó que el volumen de 
                    publicaciones no determina el éxito de una campaña cuando la 
                    creatividad, los formatos y la distribución responden al 
                    comportamiento de la audiencia.
                    </p>

                </div>
            </div>    

            
        </div>
    


</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


