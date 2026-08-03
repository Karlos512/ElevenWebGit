@extends('layouts.provider')
@section('content')
@include('partials.message_module')

{{-- <div class="row" style="margin-top: 6rem !important; margin-bottom: 4rem !important;">
    <div class="col-1"></div>
    <div class="card col-10 card-nota">
            <div class="card-header text-center">
                <h1 class="mt-5 mb-2 titulo-nota">{{ $post->titulo }}</h1>
            </div>

            <div class="card-body">
                <center>
                    <img src="{{asset('storage/postsimages')}}/{{$post->portada}}" width="60%"  class="portada-nota" alt="">
                </center>
            </div>

            <div class="card-footer">
                <div class="row mt-5">
                    <div class="col-lg-8 col-md-8 col-sm-12">
                        <div class="texto-nota">@php echo $post->articulo @endphp</div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <div class="gallery">
                            <img src="{{asset('storage/postsimages')}}/{{$post->ilustracion1}}" class="ilustracion" alt="">
                            <img src="{{asset('storage/postsimages')}}/{{$post->ilustracion2}}" class="ilustracion" alt="">
                          </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <center>
                       <div class="col-12"><a href="{{ route('blog-eleven') }}" class="boton liquid">Regresar</a></div>
                    </center>
                </div>
            </div>
    </div>
    <div class="col-1"></div>
</div> --}}

<section>

<article class="magazine-post-section bg-black text-white min-vh-100 py-5">
    <div class="container-fluid max-w-7xl mx-auto px-4">

        <!-- BARRA SUPERIOR: Navegación -->
        <div class="d-flex justify-content-between align-items-center pb-4 mb-4 border-bottom border-secondary-subtle font-mono extra-small">
            <a href="javascript:history.back()" class="text-orange text-decoration-none fw-bold">
                &larr; VOLVER AL LISTADO
            </a>
            <span class="text-gray">// ELEVEN PERSPECTIVES — VOL. 04</span>
        </div>

        <!-- 1. HERO SPLIT: Título a la Izquierda + Imagen de Portada a la Derecha -->
        <div class="row g-4 align-items-center pb-5 mb-5 border-bottom border-secondary-subtle">
            <div class="col-lg-6">
                <span class="badge-tag font-mono text-orange mb-3 d-inline-block">// SOCIAL MEDIA STRATEGY</span>
                <h1 class="magazine-title text-uppercase fw-black mb-4">
                    {{ $post->titulo }}
                </h1>
                <p class="magazine-lead text-gray mb-4">
                    Publicas con frecuencia, pero los likes y shares no llegan. El problema no siempre es el algoritmo, muchas veces es la falta de estrategia.
                </p>
                <div class="d-flex align-items-center gap-3 font-mono extra-small text-gray">
                    <span>LECTURA: 5 MIN</span>
                    <span>/</span>
                    <span>BY ELEVEN</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="magazine-cover-wrapper position-relative">
                    <img src="{{asset('storage/postsimages')}}/{{$post->portada}}" alt="{{ $post->title }}" class="magazine-cover-img w-100">
                    <div class="cover-frame-accent"></div>
                </div>
            </div>
        </div>

        <!-- 2. CONTENIDO PRINCIPAL EN 2 COLUMNAS (Índice + Texto) -->
        <div class="row g-5">

            <!-- Columna Izquierda: Índice / Progreso Flotante -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sticky-top" style="top: 120px;">
                    <span class="font-mono text-gray extra-small d-block mb-3">// EN ESTA NOTA</span>
                    <ul class="list-unstyled article-index font-mono extra-small">
                        <li class="active"><a href="#error-1">01. Marca vs Audiencia</a></li>
                        <li><a href="#error-2">02. Copys Genéricos</a></li>
                        <li><a href="#solucion">03. La Solución 80/20</a></li>
                    </ul>

                    <div class="mt-5 pt-4 border-top border-secondary-subtle">
                        <button onclick="window.history.back()" class="btn btn-outline-orange w-100 font-mono extra-small py-2">
                            REGRESAR
                        </button>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Lectura Dinámica -->
            <div class="col-lg-8 offset-lg-1">
                <div class="magazine-body">


                    {!! $post->content !!}

                    @php echo $post->articulo @endphp
                    <!-- Imagen Adicional 1 de la BD (Estilo Bloque Completo) -->
                    @if(isset($post->ilustracion2))
                        <div class="full-break-image my-5 position-relative">
                            <img src="{{asset('storage/postsimages')}}/{{$post->portada}}" alt="Detalle" class="w-100 rounded-2">
                            <span class="img-caption font-mono">// FIG 01. ANÁLISIS DE INTERACCIÓN Y CONVERSIÓN</span>
                        </div>
                    @endif

                    <!-- Bloque Destacado / Cierre CTA -->
                    <div class="magazine-cta-box my-5 p-4 p-md-5">
                        <span class="font-mono text-orange extra-small d-block mb-2">// TAKE ACTION</span>
                        <h3 class="fw-black text-uppercase mb-3">¿Listo para transformar tus redes en una comunidad?</h3>
                        <p class="text-gray small mb-4">En Eleven convertimos métricas en insights y creatividad en resultados reales.</p>
                        <a href="/contacto" class="btn btn-orange font-mono">HABLEMOS DE TU ESTRATEGIA &rarr;</a>
                    </div>

                    <!-- Botón Regresar Mobile -->
                    <div class="d-block d-lg-none text-center my-4">
                        <a href="javascript:history.back()" class="btn btn-outline-orange w-100 font-mono">
                            &larr; REGRESAR AL LISTADO
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</article>
</section>









    @include('modals.avisoprivacidad')
    @include('modals.terminosycondiciones')
@endsection
