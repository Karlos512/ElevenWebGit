@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

<section id="banner">
    <!-- Contenedor para agrupar los textos y posicionarlos sobre el fondo -->
    <div class="banner-content">
        <h1 class="hero-main-title text-uppercase">
            It´s time <br class="d-none d-sm-inline">
            to create
        </h1>

        <!-- Subtítulo con efecto de máquina de escribir -->
        <p class="hero-subtitle text-uppercase parrafo">
            <span id="typing-text"></span><span class="typing-cursor">|</span>
        </p>

        {{-- <h3 id="txt2" class="text-uppercase">
            WHEN EVERYTHING <br>ALIGNS, IDEAS IGNITE.
        </h3> --}}
    </div>

    <img id="arrow1" src="{{ asset('images/home/a.png')}}" alt="">
    <img src="{{ asset('images/home/banner.png')}}" id="fondo" alt="">
</section>

<section id="about-section" class="py-5 bg-black text-white">
    <div class="container py-md-4">

        <div class="badge-connecting d-inline-flex align-items-center gap-2 rounded-pill text-uppercase">
            <span class="ping-dot"></span>
            <span class="badge-text">{{ __('hero_connecting') }}</span>
        </div>

        <!-- Fila del Título Masivo -->
        <div class="row mb-5">
            <div class="col-8">
                <h2 class="about-main-title text-uppercase">
                    Esto es 11:11 <br>
                    Esto es Eleven
                </h2>
            </div>
            <div class="col-4">
                <img src="{{asset('images/home/about.png')}}" id="img-about-desktop" alt="">
            </div>
        </div>

        <!-- Fila de los Párrafos en Columnas -->
        <div class="row g-4 justify-content-between">

            <!-- Columna Izquierda -->
            <div class="col-md-5">
                <p class="about-lead">
                    <strong class="text-white">En Eleven lo tenemos claro:</strong> no hacemos campañas bonitas. Hacemos ideas que se sienten, se comparten y se viven en las pantallas que importan. No seguimos fórmulas, mezclamos las nuestras:
                </p>
                <h4 class="about-highlight mt-4">
                    Insight + Ideas + Entretenimiento + Tecnología = Resultados que cuentan historias.
                </h4>
            </div>

            <!-- Columna Derecha -->
            <div class="col-md-5">
                <p class="about-text text-muted-custom" style="color: #FF4A00 !important;">
                    El mundo no necesita más anuncios. <br>
                    Necesita más momentos memorables. <br>
                    Eso buscamos crear.
                </p>
                <h4 class="about-highlight mt-4">
                    ¿Perfectos? Nunca. <br>
                    ¿Auténticos? Siempre.
                </h4>
            </div>

        </div>
    </div>
</section>

<section class="casos-exito-section bg-black text-white py-5 mt-5">
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- ENCABEZADO DE LA SECCIÓN -->
        <div class="text-center mb-5">
            <h2 class="casos-title text-uppercase fw-black mb-3">WHEN BRANDS ALIGN</h2>
            <p class="casos-subtitle text-gray max-w-xl mx-auto">
                Sabemos que no existe una sola fórmula para todas las marcas.<br>
                Por eso integramos estrategia, data, creatividad y ejecución en un mismo flujo de trabajo.
            </p>
        </div>

        <!-- GRID DE LOGOS (4 COLUMNAS) -->
        <div class="row g-3 g-md-4 mb-5 justify-content-center">

            <!-- Ejemplo de Tarjeta de Logo (Iterar sobre el array de marcas) -->
            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/ekco.png') }}" alt="EKCO" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/liverpool.png') }}" alt="Liverpool" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/dr.png') }}" alt="Dr. Beckmann" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/pepsi.png') }}" alt="Pepsi" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/ricitos.png') }}" alt="Ricitos de Oro" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/salud.png') }}" alt="Laboratorio Acceso Salud" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/maruchan.png') }}" alt="Maruchan" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/pablo.png') }}" alt="San Pablo Natural" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/aurrera.png') }}" alt="Aurrera" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/btfmedia.png') }}" alt="BTFMEDIA" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/danone.png') }}" alt="BTFMEDIA" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/gepp.png') }}" alt="GEPP" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/farmaciasp.png') }}" alt="Farmacias San Pablo" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/carvajal.png') }}" alt="Carvajal" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/vw.png') }}" alt="VW" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/tuny.png') }}" alt="Tuny" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/ambiance.png') }}" alt="Ambiance" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/decat.png') }}" alt="Decathon" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/corona.png') }}" alt="Corona" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/bud.png') }}" alt="Bud Ligth" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/capent.png') }}" alt="Capent" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/chopo.png') }}" alt="Chopo" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/loreal.png') }}" alt="Loreal" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/tec.png') }}" alt="Sorteos Tecnologico de Monterrey" class="brand-logo">
                </div>
            </div>

        </div>

        <div class="row g-4 pt-4 border-dark-subtle mt-3">

            <!-- Columna 1 -->
            <div class="col-12 col-md-4">
                <div class="service-group mb-4">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">BRAND STRATEGY & CREATIVE PLATFORMS</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li style="color: #FF4A00 !important;">EKCO — COMUNICACIÓN DE CAMPAÑA 90 AÑOS</li>
                        <li style="color: #FF4A00 !important;">LIVERPOOL — CLIENTE CONSENTIDO</li>
                        <li style="color: #FF4A00 !important;">PEPSI — LEGACY 120 AÑOS</li>
                    </ul>
                </div>

                <div class="service-group">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">ENTERTAINMENT & CAMPAIGN ARTS</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li style="color: #FF4A00 !important;">DISNEY — SOY TU FAN</li>
                        <li style="color: #FF4A00 !important;">CAMPAIGN ARTS (DISNEY · NETFLIX · PRIME VIDEO · HBO)</li>
                    </ul>
                </div>
            </div>

            <!-- Columna 2 -->
            <div class="col-12 col-md-4">
                <div class="service-group mb-4">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">SOCIAL MEDIA & BRAND CONTENT</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li style="color: #FF4A00 !important;">DR. BECKMANN</li>
                        <li style="color: #FF4A00 !important;">RICITOS DE ORO</li>
                        <li style="color: #FF4A00 !important;">SAN PABLO NATURAL</li>
                        <li style="color: #FF4A00 !important;">LABORATORIO ACCESO SALUD</li>
                    </ul>
                </div>

                <div class="service-group">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">PREMIUM CONTENT & AUDIOVISUAL PRODUCTION</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li style="color: #FF4A00 !important;">PEPSI BLACK</li>
                    </ul>
                </div>
            </div>

            <!-- Columna 3 -->
            <div class="col-12 col-md-4">
                <div class="service-group mb-4">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">INFLUENCER MARKETING & COMMUNITY BUILDING</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li style="color: #FF4A00 !important;">MARUCHAN — SOPART 2025</li>
                        <li style="color: #FF4A00 !important;">MARUCHAN — ACADEMIA DEL ANTOJO</li>
                        <li style="color: #FF4A00 !important;">BODEGA AURRERA — HOT SALE 2024</li>
                    </ul>
                </div>

            </div>

        </div>

    </div>
</section>


<section id="contact-section">

<section id="contact-desktop" class="py-5 bg-black text-white">
    <div class="container-fluid px-4 px-md-5">

        <div class="badge-connecting d-inline-flex align-items-center gap-2 rounded-pill text-uppercase">
            <span class="ping-dot"></span>
            <span class="badge-text">{{ __('hero_connecting') }}</span>
        </div>

        <div class="row gy-5 align-items-start">

            <!-- Columna Izquierda (Espacio para arte, mapa o imagen si aplica) -->
            <div class="col-lg-6 d-none d-lg-block" id="left-site">
                <!-- Si llevas una imagen decorativa o gráfica, va aquí -->
            </div>

            <!-- Columna Derecha (Título, Texto y Formulario) -->
            <div class="col-lg-6">
                <!-- Título masivo al estilo Eleven -->
                <h2 class="contact-title text-uppercase">
                    It´s 11:11<br>
                    somewhere
                </h2>

                <p class="contact-sentence">
                    Las buenas ideas no esperan
                </p>

                <!-- Sub-grid: Texto de llamado a la acción + Formulario Livewire -->
                <div class="row g-4 mt-2">

                    <!-- Preguntas / Cierre -->
                    <div class="col-md-6 listado">
                        <p class="contact-questions">
                            ¿Tienes una marca? <br>
                            ¿Tienes una idea? <br>
                            ¿Tienes dudas?<br>
                            ¿Tienes ganas de romper la pantalla?<br>
                            <span class="text-muted-custom">En el buen sentido…</span>
                        </p>

                        <div class="mt-4">
                            <a href="#" class="btn-eleven-work">Trabaja con Eleven &rarr;</a>
                        </div>
                    </div>

                    <!-- Componente Livewire del Formulario -->
                    <div class="col-md-6 form-container">
                        @livewire('formcontact')
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

</section>



@include('modals.teameleven')
@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
    // alert("Ancho de la pantalla: " + screen.width + "px");

    const banner = document.getElementById('banner');
    const observerBanner = new IntersectionObserver(
        (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                $(".text-banner").toggle("drop");
                $("#txt2").toggle("drop");
                $("#arrow1").toggle("puff");
            }
            else {
                $(".text-banner").toggle("drop");
                $("#txt2").toggle("drop");
                $("#arrow1").toggle("puff");
            }
        });
        },
        // {
        // threshold: 0.5
        // }
        );
    observerBanner.observe(banner);

    const about = document.getElementById('about');
    const observerAbout = new IntersectionObserver(
        (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                if(screen.width < 1024){
                    $(".container-sentence-movile").toggle("drop");
                    $(".container-titles-moviles").toggle("drop");
                }else{
                    $(".titles-desktop").toggle("drop");
                    $(".container-text-desktop").toggle("drop");
                }

            } else {
                if(screen.width < 1024){
                    $(".container-sentence-movile").toggle("drop");
                    $(".container-titles-moviles").toggle("drop");
                }else{
                    $(".titles-desktop").toggle("drop");
                    $(".container-text-desktop").toggle("drop");
                }
            }
        });
        },
        // {
        // threshold: 0.5
        // }
        );
    observerAbout.observe(about);

    const contactD = document.getElementById('contact-desktop');
    const observerContact = new IntersectionObserver(
        (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                $(".contact-desktop-div").toggle("puff");
            } else {
                $(".contact-desktop-div").toggle("puff");
            }
        });
        },
        );
    observerContact.observe(contactD);

</script>

@endsection


