@extends('layouts.provider')
@section('content')
@include('partials.message_module')

{{-- @include('home.custom_styles_form') --}}

<section class="services-section bg-black text-white py-5 px-4 mt-5">
    <div class="container-fluid max-w-7xl mx-auto">
        <div class="row g-4">

            <div class="services-header mt-5 mb-5">
                <span class="services-tag d-block">WHAT WE DO</span>

                <h2 class="services-main-title text-uppercase m-0">
                    <span class="text-solid">NUESTROS</span>
                    <span class="text-solid">SERVICIOS</span>
                </h2>
            </div>

            <!-- Columna Izquierda (01 a 04) -->
            <div class="col-lg-6">
                <div class="services-block-border">

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">01. Customized Campaign Strategy & Implementation</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                Estrategia e implementación de campañas personalizadas.
                                Cada marca tiene un camino distinto. Creamos planes estratégicos hechos a medida
                                y los llevamos a la acción con precisión y creatividad.
                            </p>
                        </div>
                    </div>

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">02. Creativity</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                Ideas sin límites, pero con propósito. Nuestro motor es transformar
                                la imaginación en conceptos que sorprenden y permanecen.
                            </p>
                        </div>
                    </div>

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">03. Social Marketing</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                Las comunidades son el nuevo poder de las marcas. Generamos estrategias
                                digitales que inspiran conversación, conexión y lealtad.
                            </p>
                        </div>
                    </div>

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">04. Digital & Traditional Media Strategy</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                {{-- <strong>Estrategia de Medios Digitales y Tradicionales</strong> --}}
                                Maximizamos el impacto combinando performance digital con la fuerza de los medios tradicionales. Alcance total, resultados reales.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Columna Derecha (05 a 07 + Frase de Cierre) -->
            <div class="col-lg-6 d-flex flex-column justify-content-between">
                <div class="services-block-border mb-4">

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">05. PR & Influencers Strategy</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>Más que visibilidad, construimos confianza. Diseñamos alianzas con medios e influencers que amplifican la voz de tu marca con autenticidad.</p>
                        </div>
                    </div>

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">06. Innovative Technologies</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                Experimentamos con lo que viene: realidad aumentada, desarrollo web y
                                herramientas digitales que convierten innovación en experiencias memorables.
                            </p>
                        </div>
                    </div>

                    <div class="service-accordion-item" onclick="toggleService(this)">
                        <div class="service-header d-flex justify-content-between align-items-center">
                            <h3 class="service-title">07. Content Production and Adaptation</h3>
                            <span class="service-arrow">&rarr;</span>
                        </div>
                        <div class="service-content">
                            <p>
                                Del concepto al resultado final. Creamos y adaptamos contenido audiovisual
                                y digital que conecta con el público correcto en el momento exacto.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Bloque Manifiesto Inferior -->
                <div class="services-manifesto px-2">
                    <p class="manifesto-sub text-gray">En Eleven transformamos servicios en soluciones, y soluciones en resultados.</p>
                    <h4 class="manifesto-main fw-bold">No se trata de hacer más,<br>se trata de hacer mejor.</h4>
                </div>
            </div>

        </div>
    </div>
</section>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
    <script>
        const bloque    = document.querySelectorAll('.bloque')
        const h2        = document.querySelectorAll('.h2')

        h2.forEach( ( cadaH2 , i )=>{

            h2[i].addEventListener('click', ()=>{

                bloque.forEach( ( cadaBloque , i )=>{
                    bloque[i].classList.remove('activo')
                })
                bloque[i].classList.add('activo')
            })
        })
    </script>

    <script>
        function toggleService(element) {
            // Si quieres que solo un servicio esté abierto a la vez en todo el bloque:
            const allItems = document.querySelectorAll('.service-accordion-item');

            allItems.forEach(item => {
                if (item !== element) {
                    item.classList.remove('active');
                }
            });

            // Alternar la clase active en el elemento seleccionado
            element.classList.toggle('active');
        }
    </script>
@endsection
