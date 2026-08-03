@extends('layouts.provider')
@section('content')
@include('partials.message_module')

{{-- @include('home.custom_styles_form') --}}

{{-- ------------------------------------ --}}

<section class="blog-hero bg-black text-white py-5 px-4 position-relative overflow-hidden mt-5">
    <div class="container-fluid max-w-7xl mx-auto align-items-center">
        <div class="row align-items-center min-vh-70">

            <!-- Columna Izquierda: Mensaje + Párrafo -->
            <div class="col-lg-6 z-2 pe-lg-5 mb-5 mb-lg-0">
                {{-- <span class="blog-tag d-block mb-3">// BLOG & NEWS</span> --}}

                <h1 class="blog-title mb-4">
                    IDEAS QUE<br>
                    <span class="text-orange">VALEN LA PENA</span><br>
                    DECIR.
                </h1>

                <p class="blog-manifesto">
                    En Eleven no solo ejecutamos campañas, también compartimos lo que nos mueve. Este es un espacio para hablar de cultura digital, creatividad, tecnología y todo aquello que inspira a las marcas a evolucionar.
                </p>

                <!-- Contador / Control del slider -->
                <div class="d-flex align-items-center gap-3 mt-4">
                    <span id="current-slide" class="text-orange fw-black fs-5">02</span>
                    <span class="text-gray">/ 03</span>
                    <div class="slider-progress-bar ms-3">
                        <div class="slider-progress-fill" id="progress-bar"></div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Tarjeta Inclinada Destacada -->
            <div class="col-lg-6 position-relative d-flex justify-content-center justify-content-lg-end">
                <div class="blog-card-slider">
                    <div class="blog-card-item active">
                        <img src="{{ asset('images/blog/caratula1.png') }}" alt="Blog Eleven" class="blog-card-img">
                    </div>
                </div>
                <div class="blog-card-slider">
                    <div class="blog-card-item">
                        <img src="{{ asset('images/blog/caratula2.png') }}" alt="Blog Eleven" class="blog-card-img">
                    </div>
                </div>
                <div class="blog-card-slider">
                    <div class="blog-card-item">
                        <img src="{{ asset('images/blog/caratula3.png') }}" alt="Blog Eleven" class="blog-card-img">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@livewire('post-module')


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

