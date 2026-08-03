@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

{{-- -------------------------------------------------------------------------------- --}}
<section class="cases-hero-container text-white d-flex flex-column justify-content-between p-4 p-md-5">

    <!-- Título Principal (Montado sobre la luz de la imagen) -->
    <div class="text-center my-auto py-5">
        <h1 class="cases-hero-title text-uppercase m-0">
            <span class="d-block">WE</span>
            <span class="d-block hero-title-stroke my-2">DON'T DO</span>
            <span class="d-block">LUCKY SHOTS.</span>
        </h1>
    </div>

    <!-- Textos de soporte abajo -->
    <div class="row w-100 align-items-end mx-0">
        <div class="col-6 text-start px-0">
            <p class="hero-subtext m-0">THESE STORIES SPEAK FOR THEMSELVES.</p>
        </div>
        <div class="col-6 text-end px-0">
            <p class="hero-subtext text-orange m-0">JUST SHARP WORK WITH BOLD IDEAS.</p>
        </div>
    </div>

</section>



<section class="clients-catalog-section bg-black text-white py-5 px-4">
    <div class="container-fluid max-w-7xl mx-auto">

        <!-- Header + Filtros -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom border-secondary pb-4 mb-5 gap-3">
            <div>
                <span class="hero-tag">// CATÁLOGO DE CLIENTES</span>
                <h2 class="fs-3 fw-black text-uppercase m-0 mt-1">MARCAS QUE TRASCIENDEN (+15)</h2>
            </div>

            <!-- Filtros Rápidos -->
            <div class="d-flex gap-2 flex-wrap font-mono extra-small">
                <button class="catalog-filter-btn active">TODOS [12]</button>
                <button class="catalog-filter-btn">RETAIL</button>
                <button class="catalog-filter-btn">TECH & SAAS</button>
                <button class="catalog-filter-btn">ENTRETENIMIENTO</button>
            </div>
        </div>

        <!-- Grid de Tarjetas de Catálogo (3 o 4 columnas) -->
        <div class="row g-3">

            <!-- Card de Cliente -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-client-card p-4">
                    <span class="client-id">// 01</span>
                    <div class="client-logo-wrapper">
                        <img src="{{ asset('images/casos/presentacion/ejemplo3.png') }}" alt="Cliente" class="catalog-logo">
                    </div>
                    <div class="client-info">
                        <span class="client-name">NOMBRE BRAND</span>
                        <span class="client-service">Social Strategy</span>
                    </div>
                </div>
            </div>

            <!-- Repetir para los +10 clientes -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-client-card p-4">
                    <span class="client-id">// 02</span>
                    <div class="client-logo-wrapper">
                        <img src="{{ asset('images/casos/presentacion/ejemplo2.png') }}" alt="Cliente" class="catalog-logo">
                    </div>
                    <div class="client-info">
                        <span class="client-name">ANOTHER BRAND</span>
                        <span class="client-service">Content Creation</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-client-card p-4">
                    <span class="client-id">// 03</span>
                    <div class="client-logo-wrapper">
                        <img src="{{ asset('images/casos/presentacion/ejemplo3.png') }}" alt="Cliente" class="catalog-logo">
                    </div>
                    <div class="client-info">
                        <span class="client-name">NOMBRE BRAND</span>
                        <span class="client-service">Social Strategy</span>
                    </div>
                </div>
            </div>

            <!-- Repetir para los +10 clientes -->
            <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-client-card p-4">
                    <span class="client-id">// 04</span>
                    <div class="client-logo-wrapper">
                        <img src="{{ asset('images/casos/presentacion/ejemplo4.png') }}" alt="Cliente" class="catalog-logo">
                    </div>
                    <div class="client-info">
                        <span class="client-name">ANOTHER BRAND</span>
                        <span class="client-service">Content Creation</span>
                    </div>
                </div>
            </div>

            <!-- Card Especial: CTA "Tu marca aquí" o Contador -->
            {{-- <div class="col-6 col-md-4 col-lg-3">
                <div class="catalog-client-card catalog-cta-card p-4 text-center justify-content-center">
                    <span class="text-orange fs-4 fw-black">+ YOUR BRAND</span>
                    <span class="extra-small text-gray font-mono mt-1">HAGAMOS ALGO INCREÍBLE</span>
                </div>
            </div> --}}

        </div>

    </div>
</section>
{{-- -------------------------------------------------------------------------------- --}}

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')

@endsection
