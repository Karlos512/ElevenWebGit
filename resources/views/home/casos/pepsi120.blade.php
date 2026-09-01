@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/pepsilegacybanner.png') }}"
             alt="Pepsi Legacy Casos de Éxito"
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
                        color:#fff;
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
                PEPSI
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Pepsi Legacy - 120 Años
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
                Creative Campaign · Storytelling · Motion Design · Content Production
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
                    Con motivo de su 120 aniversario, <strong>Pepsi</strong>
                    buscaba celebrar uno de los hitos
                    más importantes de su trayectoria
                    mediante una campaña capaz de
                    reflejar su evolución cultural sin perder
                    la esencia que la ha convertido en un
                    ícono global. El reto consistía en
                    convertir más de un siglo de legado en
                    una propuesta relevante para las
                    audiencias actuales.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Las grandes marcas no celebran su historia mirando al <br>
                    pasado; la utilizan para seguir construyendo el futuro.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    Bajo el concepto NEWSTALGIA desarrollamos una campaña <br>
                    audiovisual que reinterpretó la evolución de Pepsi a través <br>
                    de ocho latas coleccionables inspiradas en distintas décadas, <br>
                    llevando ese recorrido a una experiencia diseñada para <br>
                    plataformas digitales.
                </p>
                <p class="case-text-long text-gray mb-0">
                    La iniciativa se desarrolló en dos etapas: una fase global <br>
                    inspirada en celebridades y momentos que marcaron distintas <br>
                    épocas, y una adaptación para México construida a partir de <br>
                    referentes culturales y recuerdos compartidos por el público <br>
                    local. A partir de esta estructura desarrollamos recorridos de <br>
                    contenido dirigidos a cuatro generaciones, con piezas <br>
                adaptadas a los códigos y plataformas de cada audiencia.
                </p>

            </div>

        </div>


        <!-- =====================================================
             RESULTADOS
        ====================================================== -->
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
                        67 millones de
                        personas
                        alcanzadas,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        equivalente al <strong>74%</strong> de
                        los usuarios de
                        internet en México.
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
                        95.5 millones de
                        interacciones,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        superando en 135% los
                        objetivos planteados.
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
                        18.2% de
                        Engagement
                        Rate.
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:1.25rem;
                            line-height:1.12;
                    ">
                        <strong>Incremento de 17 a 20 puntos</strong>
                        en relevancia de marca.
                        <br><br>
                        <strong>Incremento de 16 a 19 puntos</strong>
                        en amor por la marca.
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
                        Las latas
                        coleccionables
                        superaron
                        la meta de
                        ventas en 8%,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:1.25rem;
                            line-height:1.12;
                    ">
                        agotándose durante
                        la campaña.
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
                            line-height:1.12;
                    ">
                        La campaña se convirtió en una de las iniciativas de
                        mejor desempeño de Pepsi México y fue reconocida
                        internacionalmente al convertirse en finalista del
                        Festival de Medios de Miami en la categoría
                        “Mejor agencia independiente de Latinoamérica”,
                        consolidándose como un ejemplo del poder del storytelling
                        y las estrategias de contenido para mantener vigente el
                        legado de una marca con más de un siglo de historia.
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
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


