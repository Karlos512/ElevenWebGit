{{-- @extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

<section id="team" style="margin-top: -4%; margin-bottom: 10%">
    <div class="container teammaster">


        <div class="row gy-4 pictures banner-principal">
            <div class="col-lg-8 col-md-8 col-8">
                <span class="campanatitulo">
                    <strong>
                        EKCO Comercial<br>
                        100 años <br>
                    </strong>
                </span>
            </div>
            <div class="col-lg-4 col-md-4 col-4">
                <div class="row">
                    <div class="col-11 d-flex justify-content-end">
                        <img src="{{ asset('images/casos/logos/ekcologo.png') }}" class="logo-marca" style="margin-top:-8%" alt="">
                    </div>
                    <div class="col-1">
                    </div>
                </div>
            </div>
        </div>
        <section class="wrapper">
            <video src="{{ asset('images/casos/videos/ekco.mp4') }}" autoplay muted loop id="js-video" class="video"></video>
            <canvas width="10" height="6" aria-hidden="true" class="canvas" id="js-canvas"></canvas>
        </section>


        <div class="row gy-4 pictures mt-5">


            <div class="col-lg-5 col-12">
                <div class="left">

                    <br> <br>
                    <span>
                        Para conmemorar el centenario de EKCO desarrollamos y produjimos el TVC
                        oficial de la marca, una pieza diseñada para conectar su legado con las
                        nuevas generaciones. Desde la concepción creativa hasta la producción
                        final, nos enfocamos en construir una narrativa audiovisual que celebrara
                        100 años de confianza en los hogares mexicanos, resaltando el papel de
                        la marca como testigo y cómplice de los momentos más significativos de la
                        vida cotidiana.
                    </span>

                    <center>
                        <img src="{{ asset('images/casos/bateriaekco.jpg') }}" alt="" width="80%" class="image-r">
                    </center>
                </div>

            </div>
            <div class="col-lg-2 col-12"></div>

            <div class="col-lg-5 col-12">
                <div class="right">
                    <center>
                        <img src="{{ asset('images/casos/ollaekco.jpg') }}" alt="" width="80%" class="image-r">
                    </center>

                    <span>
                        La propuesta creativa tomó como eje central la emotividad de lo familiar y
                        la capacidad de EKCO para trascender el tiempo como sinónimo de calidad y
                        cercanía. A través de un lenguaje visual cuidado y una producción de alto
                        nivel, dimos vida a un mensaje que no solo honra el pasado, sino que proyecta
                        a la marca hacia el futuro, consolidando su relevancia cultural y reafirmando
                        su liderazgo en la categoría de electrodomésticos.
                    </span>
                </div>
            </div>

        </div>

        <div class="row gy-4 mt-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/capent1.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-4 col-md-4 galery capent">
                <img src="{{ asset('images/casos/capent2.png') }}" class="capentpic" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery capent">
                <img src="{{ asset('images/casos/capent3.png') }}" class="capentpic" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery capent">
                <img src="{{ asset('images/casos/capent4.png') }}" class="capentpic" alt="">
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-4 col-md-4 galery">
                <img src="{{ asset('images/casos/capent5.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/capent6.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/capent7.png') }}" alt="">
            </div>
        </div>

        <div class="row mt-5">
            <center>
               <div class="col-12"><a href="{{ route('clientes-eleven') }}" class="boton liquid">Regresar</a></div>
            </center>
        </div>

    </div>
</section>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
    const video = document.getElementById("js-video");
const canvas = document.getElementById("js-canvas");

let step;

const ctx = canvas.getContext("2d");

const draw = () => {
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
};

const drawLoop = () => {
  draw();
  step = window.requestAnimationFrame(drawLoop);
};

const drawPause = () => {
  window.cancelAnimationFrame(step);
  step = undefined;
};

const init = () => {
  video.addEventListener("loadeddata", draw, false);
  video.addEventListener("seeked", draw, false);
  video.addEventListener("play", drawLoop, false);
  video.addEventListener("pause", drawPause, false);
  video.addEventListener("ended", drawPause, false);
};

const cleanup = () => {
  video.removeEventListener("loadeddata", draw);
  video.removeEventListener("seeked", draw);
  video.removeEventListener("play", drawLoop);
  video.removeEventListener("pause", drawPause);
  video.removeEventListener("ended", drawPause);
};

window.addEventListener("load", init);
window.addEventListener("unload", cleanup);
</script>
@endsection --}}

@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="{{ asset('images/casos/casos.png') }}" alt="PEPSI LEGACY Caso de Éxito" class="case-hero-img">
    </div>

    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- 3. BLOQUE INFORMATIVO (2 COLUMNAS) -->
        <div class="row my-5">

            <!-- Columna Izquierda -->
            <div class="col-12 col-md-6 pe-md-4 mb-4 mb-md-0">

                <div class="mb-4">
                    <span class="tag-pill font-mono extra-small text-orange">
                        TAG_ Brand Strategy & Creative Platforms
                    </span>
                </div>

                <h1 class="case-detail-title text-uppercase fw-black mb-3 text-nowrap">
                    RICITOS DE ORO
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Estrategia Social Media y Producción de Contenido
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Content · Social Media · Art Direction
                </div>

                <p class="case-text-short text-gray">
                    Desde 2023, Eleven acompaña la evolución digital de Ricitos de Oro
                    construyendo una estrategia de contenido capaz de evolucionar junto
                    con las necesidades de madres, padres y nuevas plataformas.
                </p>

                <p class="case-text-short text-gray">
                    La estrategia ha evolucionado de forma constante para responder a los
                    cambios de las plataformas y de la audiencia, combinando contenido
                    orgánico, campañas de pauta y coberturas especiales que permiten
                    mantener vigente la conversación alrededor de la marca sin perder
                    cercanía ni consistencia.
                </p>

            </div>


            <!-- Columna Derecha -->
            <div class="col-12 col-md-6 ps-md-4">

                <div class="d-none d-md-block" style="height: 230px;"></div>

                <p class="case-text-long text-gray mb-4">
                    Los resultados reflejan el impacto de un trabajo sostenido. Entre 2023 y<br>
                    2025, Instagram duplicó su comunidad al crecer de <strong>11,477 a 25,594<br>
                    seguidores (+123%)</strong>, mientras que TikTok pasó de ser un canal emergente<br>
                    a convertirse en uno de los principales motores de descubrimiento,<br>
                    alcanzando <strong>30,073 seguidores, 2.26 millones de reproducciones</strong> y un<br>
                    crecimiento de 162% durante 2025. En el mismo periodo, la estrategia<br>
                    permitió fortalecer el desempeño general de la marca con incrementos<br>
                    en alcance, interacción y reconocimiento en las plataformas con mayor<br>
                    potencial de crecimiento.
                </p>

                <p class="case-text-long text-gray">
                    Más que gestionar canales digitales, construimos una estrategia de<br>
                    comunicación que ha evolucionado junto con la marca, fortaleciendo su<br>
                    relevancia y la relación con su comunidad a lo largo del tiempo.
                </p>

            </div>

        </div>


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


