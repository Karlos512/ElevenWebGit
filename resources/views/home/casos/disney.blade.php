@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- 1. HERO DE IMAGEN PRINCIPAL
    {{-- <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="ruta/a/hero-disney-soy-tu-fan.jpg" alt="Disney - Soy Tu Fan" class="case-hero-img" loading="eager">
    </div> --}} -->

    {{-- --------------------------------- --}}
    <div class="hero-hud-wrapper position-relative w-100 overflow-hidden text-white">

        <img src="{{ asset('images/casos/soy_tu_fan_1.png') }}" alt="Nuestra Historia" class="hero-hud-bg">

        <div class="hero-hud-overlay"></div>

        <div class="container h-100 position-relative z-2 d-flex flex-column justify-content-center">
            <div class="hero-hud-content">

                {{-- <h1 class="hero-hud-title text-uppercase fw-black mb-4">
                    DISNEY
                </h1> --}}

            </div>
        </div>

    </div>
    {{-- --------------------------------- --}}

    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- 2. BLOQUE DE ENCABEZADO Y TEXTOS -->
            <div class="row my-5">

                <!-- Columna Izquierda -->
                <div class="col-12 col-md-6 pe-md-5 mb-4 mb-md-0">

                    <div class="mb-4">
                        <span class="tag-pill font-mono extra-small text-orange">
                            TAG_ Brand Strategy & Creative Platforms
                        </span>
                    </div>

                    <h1 class="case-detail-title text-uppercase fw-black mb-2">
                        DISNEY
                    </h1>

                    <h3 class="case-detail-subtitle fw-bold mb-3">
                        Soy Tu Fan
                    </h3>

                    <div class="case-tags font-mono text-orange mb-4 extra-small">
                        Creative Campaign · Photography · Key Visual · Social Content
                    </div>

                    <!-- ESTE ES EL PUNTO DE ALINEACIÓN -->
                    <p class="case-text-body text-gray mb-4">
                        Existen historias que no necesitan volver a presentarse; necesitan reencontrarse con la audiencia que las convirtió en un fenómeno. El regreso de Soy Tu Fan representaba mucho más que el estreno de una película. Era el reencuentro con una generación que había construido un vínculo emocional con sus personajes durante más de una década. El reto consistía en preservar esa conexión mientras se presentaba la historia a una nueva audiencia.
                    </p>

                    <p class="case-text-body text-gray">
                        En Eleven desarrollamos la estrategia visual que acompañó el lanzamiento del proyecto, construyendo un sistema creativo capaz de vivir en distintos puntos de contacto. Desde el shooting con el elenco hasta el desarrollo del póster oficial, los character banners y contenidos para redes sociales, cada pieza fue concebida para formar parte de una misma narrativa visual.
                    </p>

                </div>

                <!-- Columna Derecha -->
                <div class="col-12 col-md-6 ps-md-5">

                    <div class="d-none d-md-block" style="height: 220px;"></div>

                    <p class="case-text-body text-gray mb-4">
                        La campaña buscó equilibrar el valor emocional de una historia que ya formaba parte de la cultura popular con una propuesta gráfica contemporánea, capaz de conectar tanto con quienes esperaban su regreso como con quienes la descubrirían por primera vez. Más que adaptar piezas a distintos formatos, construimos una identidad consistente que acompañó cada momento del lanzamiento.
                    </p>

                    <p class="case-text-body text-gray">
                        El resultado fue una campaña que transformó un estreno en un reencuentro emocional, demostrando cómo una identidad visual sólida puede convertirse en parte fundamental de la conversación que acompaña el regreso de una franquicia.
                    </p>

                </div>


            </div>



        <!-- 3. IMAGEN PRINCIPAL EN TARJETÓN REDONDEADO -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/soy_tu_fan_1.png') }}" alt="Soy Tu Fan La Película Elenco" class="case-card-img" loading="lazy" decoding="async">
        </div>

        <!-- 4. GRID DE CHARACTER BANNERS (2 COLUMNAS) -->
        <div class="row g-3 g-md-4 my-4">
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/soy_tu_fan_2.png') }}" alt="Ana Claudia Talancón es Charly" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-6">
                <div class="case-card-wrapper h-100">
                    <img src="{{ asset('images/casos/soy_tu_fan_3.png') }}" alt="Martín Altomaro es Nico" class="case-card-img" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- 5. PÓSTER OFICIAL PRINCIPAL (FULL WIDTH VERTICAL) -->
        <div class="case-card-wrapper my-4">
            <img src="{{ asset('images/casos/soy_tu_fan_4.png') }}" alt="Soy Tu Fan Póster Oficial" class="case-card-img" loading="lazy" decoding="async">
        </div>

    </div>
</div>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
</script>
@endsection
