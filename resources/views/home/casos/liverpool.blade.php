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
        <div class="row my-5">

            <!-- Columna Izquierda: Títulos y Datos Rápidos -->
            <div class="col-12 col-md-5 pe-md-5 mb-4 mb-md-0">

                <!-- Badge pill con borde -->
                <div class="mb-4">
                    <span class="tag-pill font-mono extra-small text-orange">
                        TAG_ Brand Strategy & Creative Platforms
                    </span>
                </div>

                <h1 class="case-detail-title text-uppercase fw-black mb-3">
                    LIVERPOOL
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Cliente Consentido
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Campaign Strategy · Motion Design · Customer Experience
                </div>

                <p class="case-text-short text-gray">
                    Los mejores programas de lealtad no se distinguen por la cantidad de<br>
                    beneficios que ofrecen, sino por la facilidad con la que las personas<br>
                    comprenden el valor de formar parte de ellos.
                </p>

                <p class="case-text-short text-gray">
                    Con el lanzamiento de Cliente Consentido, Liverpool buscaba presentar<br> 
                    una propuesta de beneficios personalizada mediante una<br> 
                    comunicación capaz de simplificar un programa complejo y hacerlo<br> 
                    relevante para millones de clientes.
                </p>
            </div>

            <!-- Columna Derecha -->
                <div class="col-12 col-md-6 ps-md-5">

                    <div class="d-none d-md-block" style="height: 220px;"></div>

                    <p class="case-text-body text-gray mb-4">
                        A partir de este reto, diseñamos la estrategia creativa de lanzamiento y<br> 
                        construimos un sistema de comunicación basado en piezas<br> 
                        audiovisuales y motion design, concebidas para simplificar la<br> 
                        experiencia del programa sin perder profundidad. Cada contenido fue<br> 
                        diseñado para acompañar al usuario en el descubrimiento de los<br> 
                        beneficios, resolver dudas de forma visual y convertir información<br> 
                        compleja en mensajes claros, útiles y memorables.
                    </p>

                    <p class="case-text-body text-gray">
                        La campaña convirtió un programa de lealtad robusto en una<br> 
                        experiencia de comunicación clara, accesible y consistente,<br> 
                        fortaleciendo el vínculo entre Liverpool y sus clientes desde el primer<br> 
                        punto de contacto.
                    </p>

                </div>

        </div>

        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/visualiza3.png') }}" alt="Cliente Consentido" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- Bloque de 3 cards-->
         <!-- 4. GRID DE CHARACTER BANNERS (3 COLUMNAS) -->
        <div class="row g-3 g-md-4 my-4">

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-1- 1.png') }}"
                        alt="Ana Claudia Talancón es Charly"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-2- 1.png') }}"
                        alt="Martín Altomaro es Nico"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/MARTES-CAMINO-3- 1.png') }}"
                        alt="Soy Tu Fan - Personaje"
                        class="case-card-img"
                        loading="lazy"
                        decoding="async">
                </div>
            </div>

        </div>



    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


