@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

<!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/soytufanbanner.png') }}"
             alt="Soy Tu Fan Caso de Éxito"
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
                SOY TU FAN
            </h1>

            <!-- TAGS -->
            <div class="font-mono text-orange extra-small space-tittle"
                 style="
                    background:#FF4A00;
                    color:#fff !important;
                    display:inline-block;
                    padding:7px 14px;
                    border-radius:30px;
                 ">
                 Creative Campaign · Photography · Key Visual · Social Content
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
                    <strong>El regreso de Soy Tu Fan</strong> representaba 
                    mucho más que el estreno de una película. 
                    Era el reencuentro con una generación que 
                    había construido un vínculo emocional con 
                    sus personajes durante más de una 
                    década. El reto consistía en preservar esa 
                    conexión mientras se presentaba la historia 
                    a una nueva audiencia.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    En Eleven desarrollamos la estrategia visual que acompañó el 
                    lanzamiento del proyecto, construyendo un sistema creativo 
                    capaz de vivir en distintos puntos de contacto. Desde el 
                    shooting con el elenco hasta el desarrollo del póster oficial, 
                    los character banners y contenidos para redes sociales, cada 
                    pieza fue concebida para formar parte de una misma narrativa 
                    visual.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    La campaña buscó equilibrar el valor emocional de una 
                    historia que ya formaba parte de la cultura popular con una 
                    propuesta gráfica contemporánea, capaz de conectar tanto 
                    con quienes esperaban su regreso como con quienes la 
                    descubrirían por primera vez. Más que adaptar piezas a 
                    distintos formatos, construimos una identidad consistente que 
                    acompañó cada momento del lanzamiento.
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
                        El resultado fue una campaña que transformó un estreno en un reencuentro 
                        emocional, demostrando cómo una identidad visual sólida puede 
                        convertirse en parte fundamental de la conversación que acompaña el 
                        regreso de una franquicia.
                    </p>

                </div>

            </div>

        </div>


        <!-- 3. IMAGEN PRINCIPAL EN TARJETÓN REDONDEADO -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/soy_tu_fan_1.png') }}" alt="Soy Tu Fan La Película Elenco" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- 4. GRID DE CHARACTER BANNERS (2 COLUMNAS) -->
        <div class="row g-3 g-md-4 my-4">
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/soy_tu_fan_2.png') }}" alt="Ana Claudia Talancón es Charly" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/soy_tu_fan_3.png') }}" alt="Martín Altomaro es Nico" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- 5. PÓSTER OFICIAL PRINCIPAL (FULL WIDTH VERTICAL) -->
        <div class="case-card-wrapper my-4">
            <img src="{{ asset('images/casos/soy_tu_fan_4.png') }}" alt="Soy Tu Fan Póster Oficial" class="case-card-img" loading="lazy" decoding="async">
        </div>

    </div>
</div>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
</script>
@endsection
