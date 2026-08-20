@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <<!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="{{ asset('images/casos/casos.png') }}" alt="PEPSI LEGACY Caso de Éxito" class="case-hero-img">
    </div>

    <div class="container max-w-7xl mx-auto px-3 px-md-4">

    <!-- ENCABEZADO -->
    <div class="row mt-5 pt-md-4">

        <div class="col-12">

            <!-- Badge pill con borde --> 
            <div class="mb-4"> 
                <span class="tag-pill font-mono extra-small text-orange"> TAG_ Brand Strategy & Creative Platforms </span> 
            </div>

            <h1 class="case-detail-title text-uppercase fw-black mb-3">
                SAN PABLO NATURAL
            </h1>

            <h3 class="case-detail-subtitle fw-bold mb-3">
                Estrategia Social Media y Producción de Contenido
            </h3>

            <div class="case-tags font-mono text-orange mb-4 extra-small">
                Brand Strategy · Social Media · Content Creation · Art Direction
            </div>

        </div>

    </div>


    <!-- BLOQUE INFORMATIVO: 2 COLUMNAS -->
    <div class="row mb-5 pb-md-4">

        <!-- COLUMNA IZQUIERDA -->
        <div class="col-12 col-md-6 pe-md-4 mb-4 mb-md-0">

            <p class="case-text-short text-gray mb-4">
                En una categoría donde la confianza es fundamental, las marcas ya no<br> 
                solo venden productos; inspiran estilos de vida con los que las<br>
                personas quieren identificarse.
            </p>

            <p class="case-text-short text-gray mb-0">
                San Pablo Natural buscaba fortalecer su presencia digital construyendo<br>
                una comunicación que reflejara una visión moderna del bienestar,<br> 
                conectando con consumidores interesados en una vida más<br> 
                equilibrada, consciente y saludable.
            </p>

        </div>


        <!-- COLUMNA DERECHA -->
        <div class="col-12 col-md-6 ps-md-4">

            <p class="case-text-long text-gray mb-4">
                En Eleven desarrollamos una estrategia integral de contenido que<br>
                trasladó los valores de la marca a un lenguaje visual y editorial<br>
                consistente. Inspirados en el universo del wellness, el yoga y la vida fit,<br> 
                creamos una identidad digital donde cada publicación reforzaba la<br>
                idea de bienestar como un hábito cotidiano, combinando contenido<br>
                educativo, inspiración y comunicación de producto bajo una misma<br> 
                narrativa.
            </p>

            <p class="case-text-long text-gray mb-0">
                Más que generar contenido para redes sociales, ayudamos a construir<br> 
                una marca capaz de conectar emocionalmente con una comunidad <br>
                que busca bienestar como parte de su estilo de vida.
            </p>

        </div>

    </div>


    <!-- Banner -->
    <div class="case-card-wrapper my-5">
        <img src="{{ asset('images/casos/sanpablonatural.png') }}" alt="San Pablo Natural" class="case-card-img" loading="lazy" decoding="async">
    </div>





</div>

    
    <div class="container max-w-7xl mx-auto px-3 px-md-4">


        <!-- FILA 1 - CUADRADAS -->
        <div class="row g-3 mb-3">

            <!-- IMAGEN 1 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo11.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 2 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo22.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 3 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo33.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

        </div>


        <!-- FILA 2 - VERTICALES -->
        <div class="row g-3 mb-3">

            <!-- IMAGEN 4 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo44.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 0.58 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 5 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo55.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 0.58 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 6 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo6.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 0.58 / 1;
                        object-fit: cover;
                    "
                >
            </div>

        </div>


        <!-- FILA 3 - CUADRADAS -->
        <div class="row g-3">

            <!-- IMAGEN 7 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo7.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 8 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo8.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

            <!-- IMAGEN 9 -->
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/casos/sanpablo9.png') }}"
                    alt=""
                    class="img-fluid w-100"
                    style="
                        aspect-ratio: 1 / 1;
                        object-fit: cover;
                    "
                >
            </div>

        </div>

    </div>
    
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


