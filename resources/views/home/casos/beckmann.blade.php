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

    <!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) 
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="ruta/a/tu/imagen-hero-ekco.jpg" alt="EKCO Caso de Éxito" class="case-hero-img">
    </div>-->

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
                    DR. BECKMANN
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Social Media & Brand Content (2023–2026)
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Social Media · Content Creation · Art Direction
                </div>

                <p class="case-text-short text-gray">
                    Las categorías tradicionales también pueden convertirse en referentes digitales cuando encuentran una forma relevante de conectar con las personas. La consistencia no solo fortalece una marca; también construye comunidad.
                </p>

                <p class="case-text-short text-gray">
                    Desde 2023, Eleven acompaña a Dr. Beckmann en la evolución de su comunicación digital, desarrollando una estrategia de Social Media enfocada en transformar una categoría altamente funcional en una conversación cercana, útil y alineada con el día a día de las personas.
                </p>
            </div>

            <!-- Columna Derecha: Texto Descriptivo Extenso -->
             <div class="col-12 col-md-6 ps-md-5">
                <div class="d-none d-md-block" style="height: 260px;"></div>
                    <p class="case-text-long text-gray mb-4">
                        A través de una estrategia editorial y una dirección creativa consistente, desarrollamos una presencia digital basada en contenido educativo, demostraciones de producto, tendencias y formatos de entretenimiento adaptados a cada plataforma. La evolución constante del contenido permitió fortalecer la identidad de la marca y responder al comportamiento de sus audiencias.
                    </p>

                    <p class="case-text-long text-gray">
                        La estrategia evolucionó de manera continua entre 2023 y 2025, incorporando nuevos formatos, fortaleciendo la identidad visual de la marca y optimizando el contenido para responder a la dinámica propia de cada red social.
                    </p>
            </div>

        </div>


        <!-- RESULTADOS -->
        <div class="container max-w-7xl mx-auto px-3 px-md-4">

            <!-- CARD SUPERIOR -->
            <div class="row mb-4">

                <div class="col-12 col-md-6">

                    <div class="p-4 p-md-5"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <p class="mb-0">
                            Durante el periodo 2023–2025, la estrategia impulsó un
                            crecimiento sostenido en las principales plataformas
                            digitales de la marca:
                        </p>

                    </div>

                </div>

            </div>


            <!-- TRES CARDS CENTRALES -->
            <div class="row g-3 g-md-4 mb-4">

                <!-- INSTAGRAM -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            Instagram
                        </h3>

                        <p class="mb-1">
                            <strong>+24%</strong> en seguidores.
                        </p>

                        <p class="mb-1">
                            <strong>+13%</strong> en interacciones.
                        </p>

                        <p class="mb-0">
                            • Incremento constante en alcance y engagement,
                            fortaleciendo la relación con la comunidad.
                        </p>

                    </div>

                </div>


                <!-- TIKTOK -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            TikTok
                        </h3>

                        <p class="mb-1">
                            <strong>+64%</strong> en seguidores.
                        </p>

                        <p class="mb-1">
                            <strong>+541%</strong> en alcance.
                        </p>

                        <p class="mb-1">
                            <strong>+1,479%</strong> en interacciones.
                        </p>

                        <p class="mb-1">
                            <strong>+2,052%</strong> en Engagement Rate
                            respecto al periodo anterior.
                        </p>

                    </div>

                </div>


                <!-- FACEBOOK -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            Facebook
                        </h3>

                        <p class="mb-0">
                            • Crecimiento de la comunidad hasta superar los
                            <strong>238 mil seguidores</strong>, consolidando la
                            presencia histórica de la marca y manteniendo altos
                            niveles de interacción con su audiencia.
                        </p>

                    </div>

                </div>

            </div>


            <!-- CARD INFERIOR DERECHA -->
            <div class="row">

                <div class="col-12 col-md-6 offset-md-6">

                    <div class="p-4 p-md-5"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <p class="mb-0">
                            El proyecto demuestra cómo una estrategia sostenida en el
                            tiempo puede transformar una categoría funcional en una
                            comunidad digital activa y relevante.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/Frame 23.png') }}" alt=" Dr. Beckman" class="case-card-img" loading="lazy" decoding="async">
        </div>



    </div>



    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


