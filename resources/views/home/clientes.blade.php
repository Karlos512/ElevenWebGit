@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

{{-- -------------------------------------------------------------------------------- --}}
<section class="cases-hero-section position-relative d-flex flex-column justify-content-between text-white overflow-hidden mt-c">

    <div class="container-fluid px-3 px-md-5 my-auto py-5">
        <div class="row align-items-center text-center position-relative">

            <div class="col-12 col-md-3 text-md-end mb-3 mb-md-0 order-2 order-md-1">
                <p class="side-caption font-mono mb-0">
                    THESE STORIES SPEAK<br>FOR THEMSELVES.
                </p>
            </div>

            <div class="col-12 col-md-6 order-1 order-md-2 mb-3 mb-md-0">
                <h1 class="main-hero-title text-uppercase fw-black mb-0">
                    <span class="d-block line-1">WE</span>
                    <span class="d-block line-2 blurred-text">DON’T DO</span>
                    <span class="d-block line-3">LUCKY SHOTS.</span>
                </h1>
            </div>

            <div class="col-12 col-md-3 text-md-start order-3">
                <p class="side-caption font-mono mb-0">
                    JUST SHARP WORK<br>WITH BOLD IDEAS.
                </p>
            </div>

        </div>
    </div>

    <div class="pb-4"></div>

</section>

{{-- -------------------------------------------------------------------------------- --}}

<section class="cases-list-section bg-black text-white py-5">
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------EKCO---------------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2024</span>
                    <span class="text-gray">| TAG_ Brand Strategy & Creative Platforms</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">EKCO</h2>

                <h3 class="case-subtitle fw-bold mb-3">Comunicación 90 años</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Creative Platform · TVC Production · Content Ecosystem
                </div>

                <p class="case-description text-gray">
                    Pocas marcas tienen el privilegio de cumplir 90 años. Menos aún logran seguir siendo relevantes para nuevas generaciones sin perder aquello que las convirtió en un referente.
                </p>
            </div>

            <div class="col-12 col-md-7 order-1 order-md-2">
                <div class="case-media-wrapper mb-4">
                    <video autoplay muted loop playsinline preload="none"
                    poster="{{ asset('images/casos/logos/load.gif') }}" class="lazy-video case-media-content">
                        <source src="{{ asset('images/casos/videos/ekco.mp4') }}" type="video/mp4">
                        Tu navegador no soporta videos.
                    </video>
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'ekco') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

        </div>


        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------LIVERPOOL----------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-7 order-1 order-md-1">
                <div class="case-media-wrapper mb-4">
                    <img src="{{ asset('images/casos/catalogo/liver.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'liverpool') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2024</span>
                    <span class="text-gray">| TAG_ Brand Strategy & Creative Platforms</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">LIVERPOOL</h2>

                <h3 class="case-subtitle fw-bold mb-3">Cliente Consentido</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Campaign Strategy · Motion Design · Customer Experience
                </div>

                <p class="case-description text-gray">
                    Liverpool presentó Cliente Consentido con el objetivo de fortalecer la relación con sus clientes más frecuentes a través de una propuesta de valor basada en beneficios personalizados.
                </p>
            </div>

        </div>

        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- -------------------------------------------PEPSI LEGACY---------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2024</span>
                    <span class="text-gray">| TAG_ Brand Strategy & Creative Platforms</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">PEPSI</h2>

                <h3 class="case-subtitle fw-bold mb-3">Pepsi Legacy – 120 Años</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Creative Campaign · Storytelling · Motion Design · Content Production
                </div>

                <p class="case-description text-gray">
                    Con motivo de su 120 aniversario, Pepsi buscaba conmemorar uno de los hitos más importantes de su historia mediante una campaña que reflejara su evolución cultural sin perder la esencia que la ha convertido en un ícono global.
                </p>
            </div>

            <div class="col-12 col-md-7 order-1 order-md-2">
                <div class="case-media-wrapper mb-4">
                    <video autoplay muted loop playsinline preload="none"
                    poster="{{ asset('images/casos/logos/load.gif') }}" class="lazy-video case-media-content">
                        <source src="{{ asset('images/casos/videos/legacy.mp4') }}" type="video/mp4">
                        Tu navegador no soporta videos.
                    </video>
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'pepsi_legacy') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

        </div>


        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------DR BECKMAN---------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-7 order-1 order-md-1">
                <div class="case-media-wrapper mb-4">
                    <img src="{{ asset('images/casos/catalogo/drbeck.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'dr-beckmann') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2025</span>
                    <span class="text-gray">| TAG_Social Media & Brand Content</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">DR. BECKMANN</h2>

                <h3 class="case-subtitle fw-bold mb-3">Estrategia Social Media y Producción de Contenido</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Social Media · Content Creation
                </div>

                <p class="case-description text-gray">
                    Dr. Beckmann buscaba renovar su comunicación digital y conectar con consumidores que esperan contenidos útiles, entretenidos y cercanos, incluso cuando se trata de productos para el cuidado del hogar.
                </p>
            </div>

        </div>

        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- --------------------------------------------RICITOS ORO---------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2025
                    </span>
                    <span class="text-gray">| TAG_Social Media & Brand Content</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">RICITOS DE ORO</h2>

                <h3 class="case-subtitle fw-bold mb-3">Estrategia Social Media y Producción de Contenido</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Content · Social Media · Art Direction
                </div>

                <p class="case-description text-gray">
                    Ricitos de Oro buscaba fortalecer ese vínculo emocional en redes sociales mediante una comunicación que acompañará a madres y padres más allá del producto, convirtiéndose en una fuente constante de apoyo, inspiración y tranquilidad.
                </p>
            </div>

            <div class="col-12 col-md-7 order-1 order-md-2">
                <div class="case-media-wrapper mb-4">
                    <div class="case-media-wrapper mb-4">
                        <img src="{{ asset('images/casos/catalogo/ricitosoro.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                    </div>
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'rdo') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

        </div>


        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------SAN PABLO----------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-7 order-1 order-md-1">
                <div class="case-media-wrapper mb-4">
                    <img src="{{ asset('images/casos/catalogo/natural.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'san-pablo-natural') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2024</span>
                    <span class="text-gray">| TAG_Brand Strategy & Creative Platforms</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">SAN PABLO NATURAL</h2>

                <h3 class="case-subtitle fw-bold mb-3">Estrategia Social Media y Producción de Contenido</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Social Media · Content Creation · Art Direction
                </div>

                <p class="case-description text-gray">
                    San Pablo Natural buscaba fortalecer su presencia digital construyendo una comunicación que reflejara una visión moderna del bienestar, conectando con consumidores interesados en una vida más equilibrada, consciente y saludable.
                </p>
            </div>

        </div>

        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------ACCESO SALUD-------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2025
                    </span>
                    <span class="text-gray">| TAG_Social Media & Brand Content</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">LABORATORIO ACCESO SALUD</h2>

                <h3 class="case-subtitle fw-bold mb-3">Estrategia Social Media y Producción de Contenido</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Social Media · Campaign Development · Content Production
                </div>

                <p class="case-description text-gray">
                    Laboratorio Acceso Salud enfrentaba el reto de consolidar una comunicación cercana dentro de una categoría tradicionalmente técnica, demostrando que los servicios de salud también pueden comunicarse desde la empatía, la claridad y la accesibilidad.
                </p>
            </div>

            <div class="col-12 col-md-7 order-1 order-md-2">
                <div class="case-media-wrapper mb-4">
                    <div class="case-media-wrapper mb-4">
                        <img src="{{ asset('images/casos/catalogo/accesosalud.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                    </div>
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'accesosalud') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

        </div>


        {{-- ----------------------------------------------------------------------------------------------------- --}}
        {{-- ---------------------------------------------MARUCHAN 1---------------------------------------------- --}}
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <div class="row align-items-center mb-5 pb-5">

            <div class="col-12 col-md-7 order-1 order-md-1">
                <div class="case-media-wrapper mb-4">
                    <img src="images/liverpool-cliente-consentido.jpg" alt="Liverpool Cliente Consentido" class="case-media-content">
                </div>

                <div class="discover-action-wrap">
                    <a href="{{ route('cliente-eleven', 'maruchan-sopart') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                        <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                        <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                            DESCUBRIR EL PROYECTO
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                    <span class="text-white">AÑO</span>
                    <span class="text-orange">2024</span>
                    <span class="text-gray">| TAG_Influencer Marketing & Community Building</span>
                </div>

                <h2 class="case-title fw-black text-uppercase mb-3">MARUCHAN</h2>

                <h3 class="case-subtitle fw-bold mb-3">Sopart 2025</h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Influencer Marketing · Community Building · Digital Content
                </div>

                <p class="case-description text-gray">
                    Con Sopart, Maruchan buscaba consolidar un espacio donde artistas emergentes pudieran expresar su talento a través de distintas disciplinas creativas. El desafío consistía en acercar el certamen a nuevas audiencias sin perder autenticidad dentro de la comunidad artística.
                </p>
            </div>

        </div>

                {{-- ----------------------------------------------------------------------------------------------------- --}}
                {{-- ---------------------------------------------MARUCHAN 2---------------------------------------------- --}}
                {{-- ----------------------------------------------------------------------------------------------------- --}}
                <div class="row align-items-center mb-5 pb-5">

                    <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                        <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                            <span class="text-white">AÑO</span>
                            <span class="text-orange">2025
                            </span>
                            <span class="text-gray">| TAG_Influencer Marketing & Community Building</span>
                        </div>

                        <h2 class="case-title fw-black text-uppercase mb-3">MARUCHAN</h2>

                        <h3 class="case-subtitle fw-bold mb-3">Academia del Antojo 2025</h3>

                        <div class="case-tags font-mono text-orange mb-4 extra-small">
                            Influencer Strategy · Social Media · Youth Engagement
                        </div>

                        <p class="case-description text-gray">
                            Academia del Antojo nació con el objetivo de acercarse a estudiantes universitarios mediante una dinámica que mezclaba entretenimiento, participación y recompensas reales. El reto consistía en convertir una promoción digital en una experiencia culturalmente relevante para la audiencia.
                        </p>
                    </div>

                    <div class="col-12 col-md-7 order-1 order-md-2">
                        <div class="case-media-wrapper mb-4">
                            <video autoplay muted loop playsinline class="case-media-content">
                                <source src="videos/ekco-90-anos.mp4" type="video/mp4">
                                Tu navegador no soporta videos.
                            </video>
                        </div>

                        <div class="discover-action-wrap">
                            <a href="{{ route('cliente-eleven', 'maruchan-academia') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                                <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                                <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                                    DESCUBRIR EL PROYECTO
                                </span>
                            </a>
                        </div>
                    </div>

                </div>


                {{-- ----------------------------------------------------------------------------------------------------- --}}
                {{-- ---------------------------------------------DISNEY-------------------------------------------------- --}}
                {{-- ----------------------------------------------------------------------------------------------------- --}}
                <div class="row align-items-center mb-5 pb-5">

                    <div class="col-12 col-md-7 order-1 order-md-1">
                        <div class="case-media-wrapper mb-4">
                            <img src="{{ asset('images/casos/catalogo/disn.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                        </div>

                        <div class="discover-action-wrap">
                            <a href="{{ route('cliente-eleven', 'disney') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                                <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                                <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                                    DESCUBRIR EL PROYECTO
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                        <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                            <span class="text-white">AÑO</span>
                            <span class="text-orange">2024</span>
                            <span class="text-gray">| TAG_Entertainment & Campaign Arts</span>
                        </div>

                        <h2 class="case-title fw-black text-uppercase mb-3">DISNEY</h2>

                        <h3 class="case-subtitle fw-bold mb-3">Soy Tu Fan</h3>

                        <div class="case-tags font-mono text-orange mb-4 extra-small">
                            Creative Campaign · Photography · Key Visual · Social Content
                        </div>

                        <p class="case-description text-gray">
                            El regreso de Soy Tu Fan representaba mucho más que el estreno de una película. Era el reencuentro con una generación que había construido un vínculo emocional con sus personajes durante más de una década.
                        </p>
                    </div>

                </div>


                {{-- ----------------------------------------------------------------------------------------------------- --}}
                {{-- -------------------------------------------ENTERTAIMENT---------------------------------------------- --}}
                {{-- ----------------------------------------------------------------------------------------------------- --}}
                <div class="row align-items-center mb-5 pb-5">

                    <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                        <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                            <span class="text-white">AÑO</span>
                            <span class="text-orange">2025
                            </span>
                            <span class="text-gray">| TAG_Entertainment & Campaign Arts</span>
                        </div>

                        <h2 class="case-title fw-black text-uppercase mb-3">Entertainment Marketing</h2>

                        <h3 class="case-subtitle fw-bold mb-3">Disney · Netflix · Prime Video · HBO</h3>

                        <div class="case-tags font-mono text-orange mb-4 extra-small">
                            Key Art · Photography · EPK · Marketing Assets · Entertainment Marketing
                        </div>

                        <p class="case-description text-gray">
                            Durante más de cuatro años hemos colaborado con algunas de las compañías más importantes de la industria del entretenimiento desarrollando materiales creativos para el lanzamiento de películas, series y producciones originales.
                        </p>
                    </div>

                    <div class="col-12 col-md-7 order-1 order-md-2">
                        <div class="case-media-wrapper mb-4">
                            <div class="case-media-wrapper mb-4">
                                <video autoplay muted loop playsinline class="case-media-content">
                                    <source src="videos/ekco-90-anos.mp4" type="video/mp4">
                                    Tu navegador no soporta videos.
                                </video>
                            </div>
                            {{-- <div class="case-media-wrapper mb-4">
                                <img src="{{ asset('images/casos/catalogo/liver.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                            </div> --}}

                            {{-- <video autoplay muted loop playsinline class="case-media-content">
                                <source src="{{ asset('images/casos/videos/legacy.mp4') }}" type="video/mp4">
                                Tu navegador no soporta videos.
                            </video> --}}

                        </div>

                        <div class="discover-action-wrap">
                            <a href="{{ route('cliente-eleven', 'entertainment') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                                <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                                <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                                    DESCUBRIR EL PROYECTO
                                </span>
                            </a>
                        </div>
                    </div>

                </div>


                {{-- ----------------------------------------------------------------------------------------------------- --}}
                {{-- ---------------------------------------------PEPSI BLACK--------------------------------------------- --}}
                {{-- ----------------------------------------------------------------------------------------------------- --}}
                <div class="row align-items-center mb-5 pb-5">

                    <div class="col-12 col-md-7 order-1 order-md-1">
                        <video autoplay muted loop playsinline preload="none"
                        poster="{{ asset('images/casos/logos/load.gif') }}" class="lazy-video case-media-content">
                            <source src="{{ asset('images/casos/videos/black.mp4') }}" type="video/mp4">
                            Tu navegador no soporta videos.
                        </video>

                        <div class="discover-action-wrap">
                            <a href="{{ route('cliente-eleven', 'pepsi-black') }}" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                                <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                                <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                                    DESCUBRIR EL PROYECTO
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-5 order-2 order-md-2 ps-md-5 mt-4 mt-md-0">
                        <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                            <span class="text-white">AÑO</span>
                            <span class="text-orange">2024</span>
                            <span class="text-gray">| TAG_Premium Content & Audiovisual Production</span>
                        </div>

                        <h2 class="case-title fw-black text-uppercase mb-3">PEPSI</h2>

                        <h3 class="case-subtitle fw-bold mb-3">Pepsi Black</h3>

                        <div class="case-tags font-mono text-orange mb-4 extra-small">
                            Social Media · Content Strategy · Live Content · Brand Experience
                        </div>

                        <p class="case-description text-gray">
                            Con Pepsi Black, el reto consistía en fortalecer la conexión de la marca con las nuevas generaciones a través de contenidos capaces de integrarse de forma natural en los espacios donde viven sus principales pasiones: la música, el entretenimiento y la cultura.
                        </p>
                    </div>

                </div>

                {{-- ----------------------------------------------------------------------------------------------------- --}}
                {{-- ---------------------------------------------DECATHLON----------------------------------------------- --}}
                {{-- ----------------------------------------------------------------------------------------------------- --}}

                <div class="row align-items-center mb-5 pb-5">

                    <div class="col-12 col-md-5 order-2 order-md-1 pe-md-5 mt-4 mt-md-0">
                        <div class="case-meta font-mono text-uppercase mb-3 extra-small">
                            <span class="text-white">AÑO</span>
                            <span class="text-orange">2025
                            </span>
                            <span class="text-gray">| TAG_Creative Production & Media Adaptation</span>
                        </div>

                        <h2 class="case-title fw-black text-uppercase mb-3">DECATHLON</h2>

                        <h3 class="case-subtitle fw-bold mb-3">Producción de Contenido y Adaptación para Medios</h3>

                        <div class="case-tags font-mono text-orange mb-4 extra-small">
                            Creative Production · Media Adaptation · Brand Consistency
                        </div>

                        <p class="case-description text-gray">
                            Como parte de la comunicación de Decathlon, colaboramos en la producción y adaptación de materiales creativos para diferentes formatos y canales de medios, asegurando que cada pieza respetara los lineamientos globales de la marca y mantuviera una identidad visual consistente en cada punto de contacto.
                        </p>
                    </div>

                    <div class="col-12 col-md-7 order-1 order-md-2">
                        <div class="case-media-wrapper mb-4">
                            <img src="{{ asset('images/casos/catalogo/decatlon.png') }}" alt="Liverpool Cliente Consentido" class="case-media-content">
                        </div>

                        <div class="discover-action-wrap">
                            <a href="#" class="btn-discover d-inline-flex align-items-center text-white text-decoration-none font-mono">
                                <span class="discover-icon rounded-circle border border-white d-flex align-items-center justify-content-center me-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </span>
                                <span class="discover-text text-uppercase tracking-wide text-gray extra-small">
                                    DESCUBRIR EL PROYECTO
                                </span>
                            </a>
                        </div>
                    </div>

                </div>
        {{-- fin --}}
    </div>
</section>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
    <script>
    document.addEventListener("DOMContentLoaded", () => {
    const lazyVideos = document.querySelectorAll("lazy-video");

    if ("IntersectionObserver" in window) {
        const videoObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const video = entry.target;
                    video.src = video.dataset.src;
                    video.load();
                    video.play();
                    video.classList.remove("lazy-video");
                    videoObserver.unobserve(video);
                }
            });
        });

        lazyVideos.forEach(video => videoObserver.observe(video));
    }
});
    </script>
@endsection
