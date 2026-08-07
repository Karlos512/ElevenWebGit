@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

<section id="banner">
    <!-- Contenedor para agrupar los textos y posicionarlos sobre el fondo -->
    <div class="banner-content">
        <h1 class="hero-main-title text-uppercase">
            It´s time <br class="d-none d-sm-inline">
            to create.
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
                    Esto es 11:11. <br>
                    Esto es Eleven.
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
                <p class="about-text text-muted-custom">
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
            <h2 class="casos-title text-uppercase fw-black mb-3">WHEN BRANDS ALIGN.</h2>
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
                    <img src="{{ asset('images/casos/logos/aurrera.png') }}" alt="Bodega Aurrera" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/disney.png') }}" alt="Disney" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/deca.png') }}" alt="Decathlon" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/prime.png') }}" alt="Prime Video" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/hbo.png') }}" alt="HBO" class="brand-logo">
                </div>
            </div>

            <div class="col-6 col-sm-4 col-md-3">
                <div class="brand-card">
                    <img src="{{ asset('images/casos/logos/netflix.png') }}" alt="Netflix" class="brand-logo">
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
                        <li>EKCO — COMUNICACIÓN DE CAMPAÑA 100 AÑOS</li>
                        <li>LIVERPOOL — CLIENTE CONSENTIDO</li>
                        <li>PEPSI — LEGACY 120 AÑOS</li>
                    </ul>
                </div>

                <div class="service-group">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">ENTERTAINMENT & CAMPAIGN ARTS</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li>DISNEY — SOY TU FAN</li>
                        <li>CAMPAIGN ARTS (DISNEY · NETFLIX · PRIME VIDEO · HBO)</li>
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
                        <li>DR. BECKMANN</li>
                        <li>RICITOS DE ORO</li>
                        <li>SAN PABLO NATURAL</li>
                        <li>LABORATORIO ACCESO SALUD</li>
                    </ul>
                </div>

                <div class="service-group">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">PREMIUM CONTENT & AUDIOVISUAL PRODUCTION</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li>PEPSI BLACK</li>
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
                        <li>MARUCHAN — SOPART 2025</li>
                        <li>MARUCHAN — ACADEMIA DEL ANTOJO</li>
                        <li>BODEGA AURRERÁ — HOT SALE 2024</li>
                    </ul>
                </div>

                <div class="service-group">
                    <div class="d-flex align-items-start gap-2 mb-2">
                        <span class="arrow-icon">&#x2198;&#xFE0E;</span>
                        <h4 class="service-title">CREATIVE PRODUCTION & MEDIA ADAPTATION</h4>
                    </div>
                    <ul class="service-list font-mono">
                        <li>DECATHLON</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</section>
{{-- <section id="banner">
    <h2 id="txt1" class="text-banner">It´s time <br>
        to create.</h2>
    <h3 id="txt2">WHEN EVERYTHING <br>ALIGNS, IDEAS IGNITE.</h3>

    <h1 class="hero-main-title text-uppercase">
        It´s time <br class="d-none d-sm-inline">
        to create. <br>
    </h1>

    <img id="arrow1" src="{{ asset('images/home/a.png')}}" alt="">
    <img src="{{ asset('images/home/banner.png')}}" id="fondo" alt="">
</section> --}}

{{-- <section id="about" class="mt-5">
    <div class="container">
        <div class="row gy-4">

            <div class="badge-connecting d-inline-flex align-items-center gap-2 rounded-pill text-uppercase">
                <span class="ping-dot"></span>
                <span class="badge-text">{{ __('hero_connecting') }}</span>
            </div>

            <div class="col-lg-5 col-md-12 col-sm-12 container-titles-moviles">
                <p><h1 class="about-title-mov"> @php echo __('messages.txt1') @endphp </h1></p>
                <p><h1 class="about-title-mov"> @php echo __('messages.txt2') @endphp </h1></p>

            </div>
            <div class="col-lg-5 col-md-12 col-sm-12 container-sentence-movile">
                <p id="about-txt1">@php echo __('messages.txt3') @endphp</p>
            </div>
            <div class="col-lg-5 col-md-12 col-sm-12 ">
                <img src="{{asset('images/home/about.png')}}" id="img-about-desktop" alt="">

                <div class="row"id="sentence-about-movile-2">
                    <div class="col-6">
                        <p id="about-txt2">Insight + Ideas +<br>
                            Entretenimiento +<br>
                            Tecnología =<br>
                            Resultados que<br>
                            cuentan historias.</p>
                    </div>
                    <div class="col-6" id="sentence-about-movile-2-right">
                        <img src="{{asset('images/home/about.png')}}" id="img-about-mov" alt="">

                        <p id="sentence-under-img">
                            El mundo no necesita más<br>
                            anuncios. Necesita más<br>
                            momentos memorables.<br>
                            Eso buscamos crear.
                        </p>
                    </div>
                </div>

                <div class="row"id="row-under-imgabout">
                    <div class="col-6">
                        <img id="arrow2-mov" src="{{ asset('images/home/arrow2.png')}}" alt="">
                    </div>
                    <div class="col-6" id="questions">
                        <p>¿Perfectos? Nunca.<br>
                            ¿Auténticos? Siempre.</p>
                    </div>
                </div>

            </div>
            <div class="col-lg-7 col-md-12 col-sm-12 mt-5 mb-5 titles-desktop">

                <p><h1 class="about-title"> @php echo __('messages.txt1') @endphp </h1></p>
                <p><h1 class="about-title">{{ __('messages.txt2') }}</h1></p>
            </div>
        </div>

        <div class="row container-text-desktop">
            <div class="col-lg-6 col-md-6">

                <p class="about-txt1">@php echo __('messages.txt3_3') @endphp</p>

                </div>
            <div class="col-lg-6 col-md-6 mt-3">
                <p class="about-txt2">El mundo no necesita más anuncios.<br>
                    Necesita más momentos memorables.<br>
                    Eso buscamos crear.</p>
            </div>
            <div class="col-lg-6 col-md-6 mb-5">
                <p class="about-txt3">Insight + Ideas +<br>
                    Entretenimiento +<br>
                    Tecnología = Resultados<br>
                    que cuentan historias.</p>
            </div>
            <div class="col-lg-6 col-md-6 mb-5">
                <p class="about-txt4">¿Perfectos? Nunca.<br>
                    ¿Auténticos? Siempre.</p>
            </div>
            <div class="col-lg-12 col-md-12 mb-5 container-arrow">
                <img id="arrow2" src="{{ asset('images/home/arrow2.png')}}" alt="">
            </div>
        </div>
    </div>
</section> --}}

{{-- <section id="clients" class="mt-5">
    <div id="clientslider" class="owl-carousel owl-theme">

        <div class="item">
            <div class="card bg-dark text-white card-client">
                <img src="{{ asset('images/clients/card_example.jpg')}}" class="card-img" alt="...">
                <div class="card-img-overlay">
                    <span class="spin">MARKETING</span>
                    <span class="spin">GAMER</span>
                    <span class="spin">INFLUENCER</span>
                    <h5 class="card-title mt-5">Card title</h5>
                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    <p class="card-text mb-1">Last updated 3 mins ago</p>
                </div>
            </div>
        </div>

        <div class="item">
            <div class="card bg-dark text-white card-client">
                <img src="{{ asset('images/clients/card_example.jpg')}}" class="card-img" alt="...">
                <div class="card-img-overlay">
                    <span class="spin">MARKETING</span>
                    <span class="spin">GAMER</span>
                    <span class="spin">INFLUENCER</span>
                    <h5 class="card-title mt-5">Card title</h5>
                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    <p class="card-text mb-1">Last updated 3 mins ago</p>
                </div>
            </div>
        </div>

        <div class="item">
            <div class="card bg-dark text-white card-client">
                <img src="{{ asset('images/clients/card_example.jpg')}}" class="card-img" alt="...">
                <div class="card-img-overlay">
                    <span class="spin">MARKETING</span>
                    <span class="spin">GAMER</span>
                    <span class="spin">INFLUENCER</span>
                    <h5 class="card-title mt-5">Card title</h5>
                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    <p class="card-text mb-1">Last updated 3 mins ago</p>
                </div>
            </div>
        </div>

    </div>

    {{-- <div class="card bg-dark text-white card-client">
        <img src="{{ asset('images/clients/card_example.jpg')}}" class="card-img" alt="...">
        <div class="card-img-overlay">
            <span class="spin">MARKETING</span>
            <span class="spin">GAMER</span>
            <span class="spin">INFLUENCER</span>
          <h5 class="card-title mt-5">Card title</h5>
          <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
          <p class="card-text mb-1">Last updated 3 mins ago</p>
        </div>
    </div> --  }}
</section> --}}

<section id="contact-section">
{{-- <section id="contact-mobile">
    <div class="row container-contact-mobile">
        <div class="col-12" id="top-site">
            <div class="col-12">
                <p class="title-contact hero-main-title-universal">
                    It´s 11:11<br>
                    somewhere.
                </p>
                <p class="contact-sentence">
                    Las buenas ideas no esperan.
                </p>
            </div>
        </div>

        <div class="col-6 mb-5 text-center">
            @livewire('formcontact')
        </div>
        <div class="col-6 listado">
            ¿Tienes una marca? <br>
            ¿Tienes una idea? <br>
            ¿Tienes dudas?<br>
            ¿Tienes ganas de romper la pantalla?<br>
            En el buen sentido…
        </div>

        <div class="col-12" id="bottom-site">
            <img src="{{ asset('images/home/imgcontactmobil.png')}}" class="card-img" alt="...">
        </div>
    </div>

</section> --}}
{{--
<section id="contact-desktop">
    <div class="row gy-4 contact-desktop-div">
        <div class="col-lg-6 col-md-6" id="left-site">

        </div>
        <div class="col-lg-6 col-md-6">
            <p class="title-contact hero-main-title-universal">
                It´s 11:11<br>
                somewhere.
            </p>
            <p class="contact-sentence">
                Las buenas ideas no esperan.
            </p>

            <div Class="row form-list">
                <div class="col-lg-6 col-md-6 listado">
                    ¿Tienes una marca? <br>
                    ¿Tienes una idea? <br>
                    ¿Tienes dudas?<br>
                    ¿Tienes ganas de romper la pantalla?<br>
                    En el buen sentido…

                    <br>
                    <p class="link-trabaja"><a href="" class="link-eleven-trabaja" style="color: white;">Trabaja con Eleven</a></p>
                </div>
                <div class="col-lg-6 col-md-6" style="padding: 2%;">
                    @livewire('formcontact')
                </div>
            </div>

        </div>
    </div>
</section> --}}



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
                    somewhere.
                </h2>

                <p class="contact-sentence">
                    Las buenas ideas no esperan.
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

    $('#clientslider').owlCarousel({
        loop:true,
        responsiveClass:true,
        mouseDraggable: false,
        autoplay: true,
        margin: 5,
        navigation:true,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:2
            },
            1000:{
                items:2
            }
        }
    });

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

    // const contactM = document.getElementById('contact-mobile');
    // const observerContactM = new IntersectionObserver(
    //     (entries) => {
    //     entries.forEach((entry) => {
    //         if (entry.isIntersecting) {
    //             $(".container-contact-mobile").toggle("puff");
    //         } else {
    //             $(".container-contact-mobile").toggle("puff");
    //         }
    //     });
    //     },
    //     );
    // observerContactM.observe(contactM);
</script>

@endsection


