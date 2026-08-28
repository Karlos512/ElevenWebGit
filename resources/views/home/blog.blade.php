@extends('layouts.provider')
@section('content')
@include('partials.message_module')

{{-- @include('home.custom_styles_form') --}}

{{-- ----------------------------------------------------------------- --}}
<section class="blog-slider-section bg-black text-white py-5 mt-c">
    <div class="container-fluid max-w-7xl mx-auto px-4 px-md-5">
        <div class="row align-items-center min-vh-60 g-4 g-lg-5">

            <!-- COLUMNA IZQUIERDA: Textos y Controles -->
            <div class="col-12 col-lg-5">
                <h2 class="blog-title text-uppercase fw-black mb-4">
                    IDEAS QUE<br>
                    <span class="text-orange">VALEN LA PENA</span><br>
                    DECIR.
                </h2>

                <div class="blog-description ps-3 border-start border-orange border-2 mb-5">
                    <p class="text-gray mb-0">
                        En Eleven no solo ejecutamos campañas, también compartimos lo que nos mueve. Este es un espacio para hablar de cultura digital, creatividad, tecnología y todo aquello que inspira a las marcas a evolucionar.
                    </p>
                </div>

                <!-- Paginador / Indicador -->
                <div class="d-flex align-items-center gap-3">
                    <div class="font-mono fs-5">
                        <span id="current-slide" class="text-orange fw-bold">01</span>
                        <span class="text-muted fs-6">/ <span id="total-slides">03</span></span>
                    </div>
                    <div class="blog-progress-bar">
                        <div id="blog-progress-fill" class="blog-progress-fill" style="width: 33.33%;"></div>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Visor Único de Imagen Horizontal -->
            <div class="col-12 col-lg-7">
                <div class="blog-image-viewport position-relative">

                    <!-- Imagen 1 (Activa por defecto) -->
                    <div class="blog-slide-item active">
                        <img src="ruta/a/tu/imagen-horizontal-1.jpg" alt="Idea Blog 1" class="blog-slide-img" loading="eager">
                    </div>

                    <!-- Imagen 2 -->
                    <div class="blog-slide-item">
                        <img src="ruta/a/tu/imagen-horizontal-2.jpg" alt="Idea Blog 2" class="blog-slide-img" loading="lazy">
                    </div>

                    <!-- Imagen 3 -->
                    <div class="blog-slide-item">
                        <img src="ruta/a/tu/imagen-horizontal-3.jpg" alt="Idea Blog 3" class="blog-slide-img" loading="lazy">
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
{{-- ----------------------------- --}}

@livewire('post-module')


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

