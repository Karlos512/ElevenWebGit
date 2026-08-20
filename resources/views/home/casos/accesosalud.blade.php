@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) -->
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
                LABORATORIO ACCESO SALUD
            </h1>

            <h3 class="case-detail-subtitle fw-bold mb-3">
                Estrategia Social Media y Producción de Contenido
            </h3>

            <div class="case-tags font-mono text-orange mb-4 extra-small">
                Brand Strategy · Social Media · Campaign Development · Content Production · Paid Media
            </div>

        </div>

    </div>


    <!-- BLOQUE INFORMATIVO: 2 COLUMNAS -->
    <div class="row mb-5 pb-md-4">

        <!-- COLUMNA IZQUIERDA -->
        <div class="col-12 col-md-6 pe-md-4 mb-4 mb-md-0">

            <p class="case-text-short text-gray mb-4">
                En una categoría donde la confianza es determinante, la comunicación
                debe ser tan cercana como los servicios que ofrece la marca.
            </p>

            <p class="case-text-short text-gray mb-0">
                Laboratorio Acceso Salud buscaba consolidar una presencia digital
                capaz de acercar la salud a las personas mediante una comunicación
                clara, accesible y consistente. El reto consistía en construir un
                ecosistema de contenidos que acompañara tanto el posicionamiento
                de la marca como sus objetivos comerciales.
            </p>

        </div>


        <!-- COLUMNA DERECHA -->
        <div class="col-12 col-md-6 ps-md-4">

            <p class="case-text-long text-gray mb-4">
                En Eleven desarrollamos una estrategia integral de comunicación que
                combinó contenido always-on, campañas estacionales, contenido
                educativo y campañas de Paid Media, fortaleciendo una narrativa
                cercana y coherente en todos los canales digitales.
            </p>

            <p class="case-text-long text-gray mb-0">
                Durante el primer semestre, la estrategia contribuyó a acompañar la
                apertura de 10 nuevas sucursales, fortaleciendo el posicionamiento
                digital de la marca y generando resultados de negocio a través de
                campañas orientadas a reconocimiento, tráfico y generación de
                conversaciones.
            </p>

        </div>

    </div>


    <!-- RESULTADOS -->
    <div class="row g-4">

        <!-- RESULTADO 1 -->
        <div class="col-12 col-md-6">
            <div class="border border-orange rounded-5 p-4 p-md-5 h-100"
                style="border: 1px solid #FF4A00 !important;">

                <span class="font-mono extra-small text-orange d-block mb-4">
                    RESULTADOS
                </span>

                <h3 class="fw-normal mb-0">
                    <strong>
                        Más de 51,000 conversaciones
                        iniciadas en WhatsApp
                    </strong>
                    mediante campañas de generación de leads.
                </h3>

            </div>
        </div>


        <!-- RESULTADO 2 -->
        <div class="col-12 col-md-6">
            <div class="border border-orange rounded-5 p-4 p-md-5 h-100"
                style="border: 1px solid #FF4A00 !important;">

                <span class="font-mono extra-small text-orange d-block mb-4">
                    RESULTADOS
                </span>

                <h3 class="fw-normal mb-0">
                    <strong>
                        Más de 354,000 visitas al sitio web
                    </strong>
                    impulsadas por campañas de tráfico.
                </h3>

            </div>
        </div>


        <!-- RESULTADO 3 -->
        <div class="col-12 col-md-6">
            <div class="border border-orange rounded-5 p-4 p-md-5 h-100"
                style="border: 1px solid #FF4A00 !important;">

                <span class="font-mono extra-small text-orange d-block mb-4">
                    RESULTADOS
                </span>

                <h3 class="fw-normal mb-0">
                    <strong>
                        Más de 9.5 millones de personas
                        alcanzadas y 30 millones de
                        impresiones
                    </strong>
                    mediante campañas de posicionamiento
                    de marca.
                </h3>

            </div>
        </div>


        <!-- RESULTADO 4 -->
        <div class="col-12 col-md-6">
            <div class="border border-orange rounded-5 p-4 p-md-5 h-100"
                style="border: 1px solid #FF4A00 !important;">

                <span class="font-mono extra-small text-orange d-block mb-4">
                    RESULTADOS
                </span>

                <h3 class="fw-bold mb-0">
                    Optimización del costo por conversación,
                    reduciendo el CPL de $21.17 a $4.29 MXN
                    en cinco meses.
                </h3>

            </div>
        </div>


        <!-- RESULTADO 5 -->
        <div class="col-12 col-md-9">

            <div class="p-4 p-md-5 h-100"
                style="
                    border: 1px solid #FF4A00;
                    border-radius: 38px;
                ">

                <span class="font-mono extra-small d-block mb-4"
                    style="color: #FF4A00;">
                    RESULTADOS
                </span>

                <p class="mb-0">
                    Hoy, la comunicación de Laboratorio Acceso Salud evoluciona
                    sobre una estrategia sólida que le permite responder a nuevos
                    retos, mantener consistencia en todos sus canales y seguir
                    construyendo una marca cercana y confiable.
                </p>

            </div>

        </div>

    </div>

    <!-- Banner -->
    <div class="case-card-wrapper my-5">
        <img src="{{ asset('images/casos/accesosalud.png') }}" alt=" Dr. Beckman" class="case-card-img" loading="lazy" decoding="async">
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


