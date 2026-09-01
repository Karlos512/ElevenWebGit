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

        <img src="{{ asset('images/casos/beckmannbanner.png') }}"
             alt="Dr. Beckmann Caso de Éxito"
             class="case-hero-img w-100">

     

        <!-- CONTENIDO SOBRE EL HERO -->
        <div class="position-absolute"
             style="
                left: 9%;
                bottom: 20%;
                max-width: 700px;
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
                DR. BECKMANN
            </h1>

            <!-- SUBTÍTULO -->
            <h3 class="case-detail-subtitle fw-bold mb-2"
                style="
                    color:#fff;
                    font-size:clamp(1.2rem, 2vw, 2rem);
                ">
                Social Media & Brand Content (2023–2026)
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
                Brand Strategy · Social Media · Content Creation · Art Direction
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
                    Las categorías tradicionales 
                    también pueden convertirse en 
                    referentes digitales cuando 
                    encuentran una forma relevante 
                    de conectar con las personas. La 
                    consistencia no solo fortalece 
                    una marca; también construye
                    comunidad.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Desde 2023, Eleven acompaña a Dr. Beckmann en la evolución <br>
                    de su comunicación digital, desarrollando una estrategia de <br>
                    Social Media enfocada en transformar una categoría <br>
                    altamente funcional en una conversación cercana, útil y <br>
                    alineada con el día a día de las personas.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                     A través de una estrategia editorial y una dirección creativa <br>
                    consistente, desarrollamos una presencia digital basada en <br>
                    contenido educativo, demostraciones de producto, tendencias <br>
                    y formatos de entretenimiento adaptados a cada plataforma. <br>
                    La evolución constante del contenido permitió fortalecer la <br>
                    identidad de la marca y responder al comportamiento de sus 
                    audiencias.
                </p>
                <p class="case-text-long text-gray mb-0">
                    La estrategia evolucionó de manera continua entre 2023 y <br>
                    2025, incorporando nuevos formatos, fortaleciendo la identidad <br>
                    visual de la marca y optimizando el contenido para responder <br>
                    a la dinámica propia de cada red social.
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
                        Instagram
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    <strong>+24% en seguidores.</strong>
                    <strong>+13% en interacciones.</strong><br>
                    Incremento constante en alcance y engagement, fortaleciendo la relación con la comunidad.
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
                        TikTok
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    <strong>+64%</strong> en seguidores.
                    <strong>+541%</strong> en alcance.
                    <strong>+1,479%</strong> en interacciones.<br>
                    <strong>+2,052%</strong> en Engagement Rate respecto al periodo anterior.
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
                        Facebook
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        Crecimiento de la <br>
                        comunidad hasta superar <br>
                        los <strong>238 mil seguidores</strong>, <br>
                        consolidando la presencia <br>
                        histórica de la marca y <br>
                        manteniendo altos niveles <br>
                        de interacción con su <br>
                        audiencia.
                    </p>

                </div>
            </div>



            <!-- RESULTADO 5 / CONCLUSIÓN -->
            <div class="col-12 col-md-12">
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
                            ↘
                        </span>

                    </div>


                    <!-- TEXTO FINAL -->
                    <p class="mb-0"
                    style="
                            font-size:clamp(2.50rem, 2vw, 3.65rem);
                            line-height:1.12;
                    ">
                        El proyecto demuestra cómo una estrategia sostenida en el <br>
                        tiempo puede transformar una categoría funcional en una <br>
                        comunidad digital activa y relevante.
                    </p>

                </div>
            </div>

        </div>

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/Frame 23.png') }}" alt="Dr. Beckmann" class="case-card-img" loading="lazy" decoding="async">
        </div>


        <!--$_COOKIE
        
        SECCION DESTINADA A LOS 3 POSTEOS PENDIENTES 
        
        --->

    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


