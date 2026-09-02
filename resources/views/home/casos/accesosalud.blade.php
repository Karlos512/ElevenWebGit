@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

<!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/accesosaludbanner.png') }}"
             alt="Laboratorio Acceso Salud Caso de Éxito"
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
                    TAG_Social Media & Brand Content
                </span>
            </div>

            <!-- TÍTULO -->
            <h1 class="case-detail-title text-uppercase fw-black mb-0"
                style="
                    color:#fff;
                    font-size:clamp(3.5rem, 7vw, 6rem);
                    line-height:.85;
                ">
                LABORATORIO ACCESO SALUD
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Estrategia de Social Media y Producción de Contenido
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
                Brand Strategy · Social Media · Campaign Development · Content Production · Paid Media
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
                   <strong>Laboratorio Acceso Salud</strong> buscaba 
                   consolidar una presencia digital 
                   capaz de acercar la salud a las 
                   personas mediante una 
                   comunicación clara, accesible y 
                   consistente. El reto consistía en 
                   construir un ecosistema de 
                   contenidos que acompañara tanto el 
                   posicionamiento de la marca como 
                   sus objetivos comerciales.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    En Eleven desarrollamos una estrategia integral de 
                    comunicación que combinó contenido always-on, campañas 
                    estacionales, contenido educativo y campañas de Paid Media, 
                    fortaleciendo una narrativa cercana y coherente en todos los 
                    canales digitales.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    Durante el primer semestre, la estrategia contribuyó a 
                    acompañar la apertura de 10 nuevas sucursales, fortaleciendo 
                    el posicionamiento digital de la marca y generando resultados 
                    de negocio a través de campañas orientadas a 
                    reconocimiento, tráfico y generación de conversaciones. 
                </p>

            </div>

        </div>


        <!-- =========================================================
            RESULTADOS
        ========================================================== -->
        <div class="row g-4 my-5">

            <!-- RESULTADO 1 -->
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
                        Más de 51,000 conversaciones iniciadas en WhatsApp
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    mediante campañas de generación de leads.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 2 -->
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
                        Más de 354,000 visitas al sitio web
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    impulsadas por campañas de tráfico.
                    </p>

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
                        Más de 9.5 millones de personas alcanzadas y 30 millones de impresiones
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    mediante campañas de posicionamiento de marca.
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

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        Optimización del costo por conversación,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        reduciendo el CPL de <strong>$21.17 a $4.29 MXN</strong> en cinco meses.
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
                        Hoy, la comunicación de <strong>Laboratorio Acceso Salud</strong> evoluciona sobre 
                        una estrategia sólida que le permite responder a nuevos retos, 
                        mantener consistencia en todos sus canales y seguir construyendo 
                        una marca cercana y confiable.
                    </p>

                </div>
            </div>    

            
        </div>

    <!-- Banner -->
    <div class="case-card-wrapper my-5">
        <img src="{{ asset('images/casos/accesosalud.png') }}" alt=" Acceso Salud" class="case-card-img" loading="lazy" decoding="async">
    </div>

</div>

    


    <!-- GALERÍA DE CONTENIDOS -->
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

            <div class="row g-2 g-md-3 my-4">

                <!-- IMAGEN 1 -->
                <div class="col-12 col-md-4">
                    <div class="case-gallery-item">
                        <img
                            src="{{ asset('images/casos/Frame 37.png') }}"
                            alt="Paquete Salud General"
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
                            src="{{ asset('images/casos/Frame 38.png') }}"
                            alt="Te acompañamos a prevenir"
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
                            src="{{ asset('images/casos/Frame 39.png') }}"
                            alt="Control Diabetes"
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
                            src="{{ asset('images/casos/Frame 40.png') }}"
                            alt="Dos estudios para Observar el Cerebro"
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
                            src="{{ asset('images/casos/Frame 35.png') }}"
                            alt="Tiroides en funciones importantes del cuerpo"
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
                            src="{{ asset('images/casos/Frame 36.png') }}"
                            alt="Microalbuminuria"
                            class="w-100 h-100"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>

            </div>

     </div>

    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


