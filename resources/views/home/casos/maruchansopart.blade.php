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
                    MARUCHAN
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Sopart 2025
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Influencer Marketing · Community Building · Digital Content
                </div>

                <p class="case-text-short text-gray">
                    Las marcas ganan relevancia cuando dejan de hablar únicamente 
                    de sus productos y comienzan a impulsar aquello que realmente 
                    apasiona a sus comunidades.
                </p>

                <p class="case-text-short text-gray">
                    Con Sopart 2025, Maruchan buscaba consolidar un espacio donde 
                    artistas emergentes pudieran compartir su talento y encontrar una 
                    plataforma para hacerlo visible. El desafío consistía en acercar la 
                    convocatoria a nuevas audiencias sin perder la autenticidad que 
                    caracteriza al ecosistema creativo.    
                </p>
            </div>

            <!-- Columna Derecha: Texto Descriptivo Extenso -->
             <div class="col-12 col-md-6 ps-md-5">
                <div class="d-none d-md-block" style="height: 230px;"></div>
                    <p class="case-text-long text-gray mb-4">
                        Diseñamos una estrategia de Influencer Marketing basada en la credibilidad y la 
                        conexión genuina. Seleccionamos a cuatro creadores especializados en arte y 
                        creatividad —Andreinart, LTDR, Sofía Castellanos y HablemosArte— para 
                        desarrollar una narrativa orgánica en Instagram y TikTok, integrando la 
                        convocatoria dentro de contenidos alineados con el estilo y lenguaje de cada uno.
                    </p>

                    <p class="case-text-long text-gray">
                        La campaña se conformó por 8 piezas de contenido, concebidas para explicar la 
                        dinámica, inspirar la participación y amplificar su alcance entre nuevas 
                        audiencias. La estrategia permitió que SOPART formara parte de conversaciones 
                        auténticas dentro de la comunidad creativa, fortaleciendo el posicionamiento de 
                        Maruchan como una marca que impulsa el talento emergente.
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
                        314,641 reproducciones<br> 
                        orgánicas,
                    </h3>

                    <p class="mb-0">
                        superando en <strong>42%</strong> la proyección inicial de 221 mil 
                        visualizaciones.
                    </p>
                </div>
            </div>


            <!-- RESULTADO 2 -->
            <div class="col-12 col-md-6">
                <div class="border border-orange rounded-5 p-4 p-md-5 h-100" 
                    style="border: 1px solid #FF4A00 !important;">

                    <span class="font-mono extra-small text-orange d-block mb-4">
                        RESULTADOS
                    </span>

                    <h3 class="fw-bold mb-0">
                        14,054 interacciones, con un
                        Engagement Rate de 4.47%.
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
                        CPV de $0.64,
                    </h3>

                    <h3 class="fw-normal mb-3">
                        mejorando la eficiencia<br>
                        frente al <strong>$0.97</strong> obtenido en <br>
                        la edición 2024.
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

                    <p class="mb-0">
                        Con el mismo presupuesto que el año anterior, la<br> 
                        campaña logró:
                    </p>

                    <h3 class="fw-bold mb-3">
                        +53% en reproducciones.
                    </h3>

                    <h3 class="fw-bold mb-3">
                        +47% en interacciones.
                    </h3>

                    <h3 class="fw-normal mb-3">
                        <strong>+14% en volumen de contenido</strong><br>
                        (8 vs. 7 publicaciones).
                    </h3>

                    <p class="mb-0">
                        Con el mismo presupuesto que la edición anterior, la<br>
                        campaña superó los principales indicadores de<br> 
                        desempeño, demostrando que una estrategia basada en<br> 
                        la afinidad entre creadores, audiencia y marca puede<br> 
                        generar un mayor impacto sin incrementar la inversión.
                    </p>

                </div>
            </div>

        </div>

    </div>

       

    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


