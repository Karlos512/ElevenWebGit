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
        <div class="row my-5 py-md-4">

            <!-- Columna Izquierda: Títulos y Datos Rápidos -->
            <div class="col-12 col-md-5 pe-md-5 mb-4 mb-md-0">

                <!-- Badge pill con borde -->
                <div class="mb-4">
                    <span class="tag-pill font-mono extra-small text-orange">
                        TAG_ Brand Strategy & Creative Platforms
                    </span>
                </div>

                <h1 class="case-detail-title text-uppercase fw-black mb-3">
                    PEPSI
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Pepsi Legacy - 120 Años
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Creative Campaign · Storytelling · Motion Design · Content Production
                </div>

                <p class="case-text-short text-gray">
                    Las grandes marcas no celebran su historia mirando al pasado; la utilizan para seguir construyendo el futuro.
                </p>

                <p class="case-text-short text-gray">
                    Con motivo de su 120 aniversario, Pepsi buscaba celebrar uno de los hitos más importantes de su trayectoria mediante una campaña capaz de reflejar su evolución cultural sin perder la esencia que la ha convertido en un ícono global. El reto consistía en convertir más de un siglo de legado en una propuesta relevante para las audiencias actuales.
                </p>
            </div>

            <!-- Columna Derecha: Texto Descriptivo Extenso -->
             <div class="col-12 col-md-6 ps-md-5">
                <div class="d-none d-md-block" style="height: 230px;"></div>
                    <p class="case-text-long text-gray mb-4">
                        Bajo el concepto NEWSTALGIA desarrollamos una campaña audiovisual que reinterpretó la evolución de Pepsi a través de ocho latas coleccionables inspiradas en distintas décadas, llevando ese recorrido a una experiencia diseñada para plataformas digitales.
                    </p>

                    <p class="case-text-long text-gray">
                        La iniciativa se desarrolló en dos etapas: una fase global inspirada en celebridades y momentos que marcaron distintas épocas, y una adaptación para México construida a partir de referentes culturales y recuerdos compartidos por el público local. A partir de esta estructura desarrollamos recorridos de contenido dirigidos a cuatro generaciones, con piezas adaptadas a los códigos y plataformas de cada audiencia.
                    </p>
            </div>

        </div>


    <!-- RESULTADOS -->
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <div class="row g-4">

            <!-- RESULTADO 1 -->
            <div class="col-12 col-md-6">
                <div class="border border-orange rounded-5 p-4 p-md-5 h-100"
                    style="border: 1px solid #FF4A00 !important;">

                    <span class="font-mono extra-small text-orange d-block mb-4">
                        RESULTADOS
                    </span>

                    <h3 class="fw-bold mb-0">
                        67 millones de personas alcanzadas,
                        equivalente al 74% de los usuarios
                        de internet en México.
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
                        <strong>95.5 millones de interacciones,</strong>
                        superando en 135% los objetivos planteados.
                    </h3>

                </div>
            </div>


            <!-- RESULTADO 3 -->
            <div class="col-12 col-md-6">
                <div class="border border-orange rounded-5 p-4 p-md-5"
                    style="border: 1px solid #FF4A00 !important;">

                    <span class="font-mono extra-small text-orange d-block mb-4">
                        RESULTADOS
                    </span>

                    <h3 class="fw-bold mb-3">
                        18.2% de Engagement Rate.
                    </h3>

                    <h3 class="fw-bold mb-3">
                        Incremento de 17 a 20 puntos
                        en relevancia de marca.
                    </h3>

                    <h3 class="fw-bold mb-0">
                        Incremento de 16 a 19 puntos
                        en amor por la marca.
                    </h3>

                </div>
            </div>


            <!-- RESULTADO 4 -->
            <div class="col-12 col-md-6">
                <div class="border border-orange rounded-5 p-4 p-md-5"
                    style="border: 1px solid #FF4A00 !important;">

                    <span class="font-mono extra-small text-orange d-block mb-4">
                        RESULTADOS
                    </span>

                    <h3 class="fw-bold mb-3">
                        Las latas coleccionables
                        superaron la meta de ventas en
                        8%, agotándose durante la campaña.
                    </h3>

                    <p class="mb-0">
                        La campaña se convirtió en una de las iniciativas de mejor
                        desempeño de Pepsi México y fue reconocida
                        internacionalmente al convertirse en
                        <strong>finalista del Festival de Medios de Miami</strong>
                        en la categoría
                        <strong>“Mejor agencia independiente de Latinoamérica”</strong>,
                        consolidándose como un ejemplo del poder del storytelling
                        y las estrategias de contenido para mantener vigente el
                        legado de una marca con más de un siglo de historia.
                    </p>

                </div>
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


