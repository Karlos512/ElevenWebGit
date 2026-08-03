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

@include('home.custom_styles_form')

<!-- Estilos corregidos para un flujo vertical premium y espaciado -->
<style>
    body {
        background-color: #000000 !important;
        color: #ffffff !important;
    }

    /* Fondo general con el sutil destello de estudio arriba a la derecha */
    .premium-bg-glow {
        background: radial-gradient(circle at 85% 15%, rgba(211, 84, 0, 0.12) 0%, rgba(0, 0, 0, 0) 55%), #000000;
        padding-bottom: 120px;
    }

    /* Tipografías Serif Elegantes basadas en la propuesta */
    .text-serif-premium {
        font-family: 'Times New Roman', Times, Georgia, serif;
        font-weight: 500;
        letter-spacing: -0.5px;
    }

    .tracking-wide-custom {
        letter-spacing: 3px;
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* Párrafos con buen tamaño y aire para evitar el efecto amontonado */
    .text-description-lead {
        color: #a0a0a0;
        line-height: 1.8;
        font-size: 1.15rem;
        max-width: 800px; /* Evita que el texto se estire infinito a lo ancho */
    }

    .text-description-secondary {
        color: #8c8c8c;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    /* Tarjetas de Métricas del Dashboard (Sección 3) */
    .metric-card-premium {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 35px 20px;
        transition: all 0.3s ease;
    }

    .metric-card-premium:hover {
        border-color: rgba(211, 84, 0, 0.3);
        background: rgba(255, 255, 255, 0.04);
    }

    .metric-number-huge {
        font-size: 3.2rem;
        font-weight: 500;
        font-family: 'Times New Roman', Times, serif;
        color: #ffffff;
        line-height: 1;
        margin-bottom: 10px;
    }

    .metric-label-clean {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #a6a6a6;
    }

    /* Botón personalizado ovalado */
    .btn-premium-action {
        border: 1px solid #ffffff;
        color: #ffffff;
        padding: 12px 32px;
        border-radius: 30px;
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: bold;
        letter-spacing: 1px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-premium-action:hover {
        background: #ffffff;
        color: #000000;
    }

    /* Marco contenedor para el material audiovisual */
    .display-frame-box {
        background: rgba(255, 255, 255, 0.01);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 30px;
    }
</style>

<div class="premium-bg-glow">
    <div class="container py-5">

        <!-- ========================================== -->
        <!-- BREADCRUMBS / NAVEGACIÓN SUPERIOR          -->
        <!-- ========================================== -->
        <div class="row mb-5 pt-3">
            <div class="col-12">
                <div class="tracking-wide-custom text-uppercase">
                    <a href="{{ route('clientes-eleven') }}" class="text-secondary text-decoration-none">Home</a>
                    <span class="mx-2">></span>
                    <a href="{{ route('clientes-eleven') }}" class="text-secondary text-decoration-none">Casos de Éxito</a>
                    <span class="mx-2">></span>
                    <span class="text-white">Ekco</span>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- BLOQUE 1: HERO HEADER (ANCHO COMPLETO)     -->
        <!-- ========================================== -->
        <section class="row mb-5 pb-5">
            <div class="col-12 col-xl-10">
                <div class="mb-3">
                    <h2 class="tracking-wide-custom text-uppercase mb-2" style="color: #d35400; font-weight: bold;">
                        CASE STUDY: EKCO
                    </h2>
                </div>

                <h1 class="display-3 text-serif-premium text-white mb-4" style="line-height: 1.1;">
                    CAMPAÑA CONMEMORATIVA:<br>100 AÑOS
                </h1>

                <p class="text-description-lead mb-4">
                    {{-- Liverpool lanzó su nuevo plan de lealtad con el objetivo de reconocer y premiar la preferencia de sus clientes. En <strong>Eleven</strong> fuimos responsables de diseñar y producir la campaña integral de lanzamiento, construida alrededor del concepto “Ser cliente consentido tiene recompensas”, que comunica de forma clara y atractiva la esencia del programa: beneficios exclusivos a la medida de cada usuario. --}}
                    Para conmemorar el centenario de EKCO desarrollamos y produjimos el TVC
                    oficial de la marca, una pieza diseñada para conectar su legado con las
                    nuevas generaciones. Desde la concepción creativa hasta la producción
                    final, nos enfocamos en construir una narrativa audiovisual que celebrara
                    100 años de confianza en los hogares mexicanos, resaltando el papel de
                    la marca como testigo y cómplice de los momentos más significativos de la
                    vida cotidiana.
                </p>

                <div class="d-flex align-items-center gap-3 mt-4 pt-2">
                    <a href="#produccion-audiovisual" class="btn-premium-action">Ver TVC Oficial</a>
                    {{-- <a href="{{ route('clientes-eleven') }}" class="text-muted small ms-4 text-decoration-none" style="letter-spacing: 1px;">
                        ← Regresar al catálogo
                    </a> --}}
                </div>
            </div>
        </section>

        <!-- Separador sutil -->
        <hr style="background-color: rgba(255,255,255,0.06); border: 0; height: 1px; margin: 60px 0;">

        <!-- ========================================== -->
        <!-- BLOQUE 2: PRODUCCIÓN AUDIOVISUAL          -->
        <!-- ========================================== -->
        <section class="row gy-4 mb-5 pb-4" id="produccion-audiovisual">
            <div class="col-12 mb-3">
                <h2 class="h3 text-serif-premium text-uppercase" style="letter-spacing: 1px;">
                    2. PRODUCCIÓN DE CONTENIDO AUDIOVISUAL
                </h2>
            </div>

            <!-- Párrafos descriptivos ocupando buen ancho -->
            <div class="col-12 col-lg-10 mb-4">

                <p class="text-description-secondary mb-3">
                    La propuesta creativa tomó como eje central la emotividad de lo familiar y
                    la capacidad de EKCO para trascender el tiempo como sinónimo de calidad y
                    cercanía.                </p>
                <p class="text-description-secondary">
                    A través de un lenguaje visual cuidado y una producción de alto
                    nivel, dimos vida a un mensaje que no solo honra el pasado, sino que proyecta
                    a la marca hacia el futuro, consolidando su relevancia cultural y reafirmando
                    su liderazgo en la categoría de electrodomésticos.                </p>
            </div>

            <!-- Contenedor del Arte Principal (Vídeo/TVC) a formato grande -->
            <div class="col-12 mb-4">
                <div class="display-frame-box text-center">
                    <span class="tracking-wide-custom d-block mb-3" style="font-size: 0.7rem;">TVC OFICIAL</span>
                    <img src="{{ asset('images/casos/liver1.png') }}" alt="Liverpool TVC Principal" class="img-fluid rounded" style="width: 100%; max-height: 550px; object-fit: cover; border: 1px solid rgba(255,255,255,0.08);">
                </div>
            </div>

            <!-- Segunda imagen del caso (Material de Campaña) a ancho completo -->
            <div class="col-12 mt-4">
                <div class="p-2" style="background: rgba(255,255,255,0.01); border-radius: 12px; border: 1px solid rgba(255,255,255,0.04);">
                    <img src="{{ asset('images/casos/liver2.png') }}" alt="Arte de Campaña Completo" class="img-fluid rounded w-100">
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- BLOQUE 3: IMPACTO Y RESULTADOS (DASHBOARD) -->
        <!-- ========================================== -->
        <section class="row gy-4 my-5 pt-2">
            <div class="col-12 mb-2">
                <h2 class="h3 text-serif-premium text-uppercase" style="letter-spacing: 1px;">
                    3. IMPACTO Y ALCANCE DIGITAL
                </h2>
            </div>

            <!-- Grid de Métricas Limpio y Espaciado -->
            <div class="col-12">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <div class="metric-card-premium">
                            <div class="metric-number-huge">100K+</div>
                            <div class="metric-label-clean">Interacciones</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="metric-card-premium">
                            <div class="metric-number-huge">1.2M+</div>
                            <div class="metric-label-clean">Alcance Digital</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="metric-card-premium">
                            <div class="metric-number-huge">500K+</div>
                            <div class="metric-label-clean">Vistas TVC</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="metric-card-premium">
                            <div class="metric-number-huge">20%</div>
                            <div class="metric-label-clean">Engagement</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Texto de conclusión debajo del dashboard -->
            <div class="col-12 col-lg-10 mt-5">
                <p class="text-description-secondary small" style="border-left: 2px solid #d35400; padding-left: 15px;">
                    De esta forma, consolidamos el lanzamiento del programa como un diferenciador clave en el mercado de retail, posicionando a Liverpool como referente en innovación y cercanía con sus clientes.
                </p>
            </div>
        </section>

        <!-- Separador sutil -->
        <hr style="background-color: rgba(255,255,255,0.06); border: 0; height: 1px; margin: 60px 0;">

        <!-- ========================================== -->
        <!-- BLOQUE 4: RECUADROS COMPLEMENTARIOS / FEED -->
        <!-- ========================================== -->
        <section class="row gy-4">
            <div class="col-12 mb-2">
                <h3 class="h5 text-uppercase tracking-wide-custom" style="color: #6c757d;">Entregables / Social Media Feed</h3>
            </div>

            <div class="col-12">
                <div class="row g-4 justify-content-center">
                    <div class="col-12 col-md-4">
                        <div class="p-2 h-100" style="background: #080808; border-radius: 12px; border: 1px solid #161616;">
                            <img src="{{ asset('images/casos/liver3.png') }}" alt="Feed 1" class="img-fluid rounded w-100">
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-2 h-100" style="background: #080808; border-radius: 12px; border: 1px solid #161616;">
                            <img src="{{ asset('images/casos/liver4.png') }}" alt="Feed 2" class="img-fluid rounded w-100">
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-2 h-100" style="background: #080808; border-radius: 12px; border: 1px solid #161616;">
                            <img src="{{ asset('images/casos/liver5.png') }}" alt="Feed 3" class="img-fluid rounded w-100">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón de retorno inferior definitivo -->
            <div class="col-12 text-center mt-5 pt-4">
                <a href="{{ route('clientes-eleven') }}" class="btn-premium-action">
                    Regresar al Catálogo completó
                </a>
                {{-- <a href="#produccion-audiovisual" class="btn-premium-action">Ver TVC Oficial</a> --}}

            </div>
        </section>

    </div>
</div>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
    function show(photo){
        var html = '<center><img src="{{asset("storage/teamimages")}}/'+photo+'" width="78%" alt="" data-bs-dismiss="modal"></center>';
        $("#contentmember").html(html);
    }
</script>
@endsection
