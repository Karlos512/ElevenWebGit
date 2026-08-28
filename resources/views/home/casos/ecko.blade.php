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

    <!-- =========================================================
         HERO
    ========================================================== -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4 position-relative">

        <img src="{{ asset('images/casos/eckobanner.png') }}"
             alt="EKCO Caso de Éxito"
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
                EKCO
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Comunicación 90 años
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
                Brand Strategy · Creative Platform · TVC Production · Content Ecosystem
            </div>

        </div>

        <!-- TEXTO SUPERIOR DERECHO -->
        <div class="position-absolute d-none d-md-block"
             style="
                top:10%;
                left:54%;
             ">
            <span class="font-mono extra-small text-white">
                CASOS DE ÉXITO
            </span>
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
                    Con motivo de su aniversario,
                    <strong>EKCO</strong> buscaba transformar
                    nueve décadas de historia en
                    una campaña capaz de proyectar
                    el futuro de la marca,
                    conectando con distintas
                    audiencias a través de una
                    comunicación contemporánea
                    y consistente.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Pocas marcas tienen el privilegio de cumplir 90 años.
                    Menos aún logran seguir siendo relevantes para nuevas
                    generaciones sin perder aquello que las convirtió en un
                    referente.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    En Eleven desarrollamos la plataforma creativa integral
                    de la celebración, desde la estrategia y el concepto
                    rector "90 Años Haciendo EKCO" hasta la producción del
                    comercial oficial y un ecosistema de contenidos para
                    social media y materiales de comunicación. Cada pieza
                    fue diseñada para extender la campaña en distintos
                    formatos, manteniendo una identidad visual y narrativa
                    coherente durante toda la celebración.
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
                            ↘
                        </span>

                    </div>

                    <!-- TEXTO RESULTADOS -->
                    <p class="mb-0"
                       style="
                            font-size:clamp(1.2rem, 2vw, 1.7rem);
                            line-height:1.35;
                       ">
                        La campaña convirtió el aniversario de EKCO en una
                        plataforma de comunicación capaz de proyectar el
                        legado de la marca hacia nuevas generaciones
                        mediante una narrativa contemporánea y consistente.
                    </p>

                </div>

            </div>

        </div>


        <!-- =====================================================
             VIDEO
        ====================================================== -->
        <div class="case-video-wrapper mt-5 mb-5">

            <video autoplay muted loop playsinline
                   class="case-video-content w-100">

                <source src="{{ asset('images/casos/videos/ekco.mp4') }}"
                        type="video/mp4">

                Tu navegador no soporta el reproductor de video.

            </video>

        </div>

    </div>

</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection