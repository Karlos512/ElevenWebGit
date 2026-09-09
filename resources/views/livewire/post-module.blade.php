{{-- <div>
    <div class="row mt-5 mb-2">
        <div class="col-lg-4 col-md-3 col-sm-12 blog-parrafo2">
            <span>
                No creemos en publicar por <br>
                publicar. Creemos en compartir <br>
                ideas que suman, inspiran y <br>
                transforman.
            </span>
        </div>
        <div class="col-lg-8 col-md-9 col-sm-12">
            <ul class="nav filter-news">
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('CULTURA DIGITAL')">CULTURA <br> DIGITAL</a>
                </li>
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('BEHIND THE SCENES')" >BEHIND <br>THE <br>SCENES</a>
                </li>
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('VOCES DEL EQUIPO')">VOCES <br>DEL <br>EQUIPO</a>
                </li>
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('NEWS ELEVEN')">NEWS <br>ELEVEN</a>
                </li>
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('PERSPECTIVA ESTRATEGICA')">PERSPECTIVA <br>ESTRATÉGICA</a>
                </li>
                <li class="nav-item item-custom">
                    <a class="nav-link" wire:click="filtra('')">ANYTHING</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-12 text-center mt-5">
            @if($filtro != '')
                <h2 class="categoria-blog">{{$filtro}}</h2>
            @else
                <h2 class="categoria-blog">ANYTHING</h2>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 col-sm-12 mt-5">
            <center>
                <ul class="list-group list-group-flush list-posts">
                    @forEach($recientes as $key => $post)
                        <li class="list-group-item item-custom" wire:click="cambiar({{ $key }})">{{ $post->titulo }}</li>
                    @endforEach
                </ul>
            </center>

        </div>
        <div class="col-lg-7 col-sm-12">
            <center>
                <div class="card col-8 card-post">
                    <div class="bg">
                        @empty($nota)
                            <p>Sin resultados por el momento.</p>
                        @else
                        <div class="card-header text-center card-titulo">
                            {{ $nota->titulo }}
                        </div>

                        <div class="card-body card-image">
                            <img src="{{asset('storage/postsimages')}}/{{$nota->portada}}" alt="" wire:click="incrementar()" style="cursor: pointer">
                        </div>

                        <div class="card-footer card-resumen">
                            {{ $nota->resumen}} <a href="{{ route('post', $nota->slug) }}">Leer nota completa...</a>
                        </div>

                        @endempty



                    </div>

                </div>
                {{ $current }}/{{ $size }}
            </center>
        </div>
    </div>

</div> --}}


{{-- seccion beta --}}
<section class="blog-feed-section bg-black text-white py-5 px-4">
    <div class="container-fluid max-w-7xl mx-auto">

        <!-- Menu categorias -->
        <div class="blog-categories-wrapper mb-5 border-bottom border-secondary pb-3">
            <ul class="nav nav-tabs blog-nav-tabs border-0 flex-nowrap overflow-x-auto overflow-y-hidden gap-4">
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == '' ? 'active' : '' }}" wire:click="filtra('')">TODOS</button>
                </li>
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == 'CULTURA DIGITAL' ? 'active' : '' }}" wire:click="filtra('CULTURA DIGITAL')">CULTURA DIGITAL</button>
                </li>
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == 'BEHIND THE SCENES' ? 'active' : '' }}" wire:click="filtra('BEHIND THE SCENES')">BEHIND THE SCENES</button>
                </li>
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == 'VOCES DEL EQUIPO' ? 'active' : '' }}" wire:click="filtra('VOCES DEL EQUIPO')">VOCES DEL EQUIPO</button>
                </li>
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == 'NEWS ELEVEN' ? 'active' : '' }}" wire:click="filtra('NEWS ELEVEN')">NEWS ELEVEN</button>
                </li>
                <li class="nav-item">
                    <button class="blog-tab-btn {{ $filtro == 'PERSPECTIVA ESTRATEGICA' ? 'active' : '' }}" wire:click="filtra('PERSPECTIVA ESTRATEGICA')">PERSPECTIVA ESTRATÉGICA</button>
                </li>
            </ul>
        </div>

        <!-- 2. CONTENIDO PRINCIPAL EN 2 COLUMNAS -->
        {{--nuevo diseño  --}}

    <div class="row g-5 align-items-start">
        @if(!empty($recientes))
            <!-- Columna Izquierda: Lista / Sidebar de Artículos -->
            <div class="col-lg-5">
                <div class="blog-list-wrapper d-flex flex-column gap-3">
                        @forEach($recientes as $key => $post)
                        <article class="blog-list-item active p-3" wire:click="cambiar({{ $key }})">
                            <span class="blog-item-meta d-block text-orange small mb-1">{{ $post->tipo }}</span>
                            <h4 class="blog-item-title m-0">{{ $post->titulo }}</h4>
                            {{-- <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="text-gray extra-small">5 min read</span>
                                <span class="item-arrow">&rarr;</span>
                            </div> --}}
                        </article>
                        @endforEach
                </div>
            </div>

            <!-- Columna Derecha: Vista Previa-->
            <div class="col-lg-7">
                <div class="blog-featured-card bg-dark-card border border-secondary p-4 p-md-5 rounded">

                        <div class="featured-img-wrapper mb-4 rounded overflow-hidden">
                            <img src="{{asset('storage/postsimages')}}/{{$nota->portada}}" wire:click="incrementar()" alt="Preview Blog" class="w-100 object-fit-cover" style="height: 280px; cursor: pointer">
                        </div>

                        <span class="badge bg-orange text-black font-mono mb-3">DESTACADO</span>

                        <h2 class="featured-title text-uppercase fw-black mb-3">
                            {{ $nota->titulo }}
                        </h2>

                        <p class="featured-excerpt text-gray mb-4">
                            {{ $nota->resumen}}
                        </p>

                        <a href="{{ route('post', $nota->slug) }}" class="btn-eleven-link d-inline-flex align-items-center gap-2 text-orange fw-bold text-decoration-none">
                            LEER NOTA COMPLETA <span>&rarr;</span>
                        </a>
                </div>
            </div>
        @else
            <div class="col-lg-12">
                <article class="blog-list-item active p-3 text-center">
                    <h4 class="blog-item-title m-0">¡POR EL MOMENTO NO HAY NOTAS DE {{ $filtro }}!</h4>
                </article>
            </div>
        @endif

    </div>
    {{-- Fin Listado/preview--}}




</div>
</section>
