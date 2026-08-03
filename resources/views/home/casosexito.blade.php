@extends('layouts.provider')
@section('content')
@include('partials.message_module')


<section class="casos-exito-section bg-black text-white py-5 mt-5">
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- ENCABEZADO DE LA SECCIÓN -->
        <div class="text-center mb-5">
            <h2 class="casos-title text-uppercase fw-black mb-3">CASOS DE ÉXITO</h2>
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



                        {{-- <div class="item">
                            <img src="{{ asset('images/casos/presentacion/ejemplo5.png') }}" alt="">
                        </div>
                    </div> --}}


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

