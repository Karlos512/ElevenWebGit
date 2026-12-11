@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    @include('home.casos.banner', [
        'img'      =>  asset('images/casos/sanpablobanner.png'),
        'tag'      => 'TAG_Social Media & Brand Content',
        'client'   => 'SAN PABLO NATURAL',
        'title'    => 'Estrategia de Social Media y Producción de Contenido',
        'category' => 'Brand Strategy · Social Media · Content Creation · Art Direction'
    ])


    <!-- =========================================================
         CONTENIDO PRINCIPAL
    ========================================================== -->
    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- =====================================================
             BLOQUE INTRODUCTORIO
        ====================================================== -->
        <div class="row my-5 py-md-4 gx-md-5">

            <!-- COLUMNA IZQUIERDA -->
            <div class="col-12 col-md-5 mb-5 mb-md-0">

                <p class="case-text-long mb-0"
                   style="
                        font-size:clamp(1.5rem, 2.3vw, 2.35rem);
                        line-height:1.02;
                   ">
                   <strong>San Pablo Natural</strong> buscaba fortalecer
                   su presencia digital construyendo
                   una comunicación capaz de reflejar
                   una visión moderna del bienestar y
                   conectar con consumidores
                   interesados en una vida más
                   equilibrada, consciente y saludable. El
                   reto consistía en desarrollar una
                   identidad de contenido que
                   trascendiera la comunicación de
                   producto para generar una conexión
                   más profunda con su comunidad.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    En Eleven desarrollamos una estrategia integral de social <br>
                    media y producción de contenido que tradujo los valores de la <br>
                    marca en una narrativa visual y editorial consistente. <br>
                    Inspirados en el universo del wellness, construimos un <br>
                    ecosistema de contenidos donde cada publicación reforzaba <br>
                    la idea del bienestar como un hábito cotidiano, combinando <br>
                    inspiración, contenido educativo y comunicación de producto <br>
                    bajo una misma dirección creativa.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    La propuesta se apoyó en una dirección de arte coherente con <br>
                    el posicionamiento de la marca, cuidando que cada pieza<br>
                    transmitiera cercanía, equilibrio y autenticidad. Más que<br>
                    generar publicaciones aisladas, desarrollamos una comunicación<br>
                    capaz de construir una experiencia de marca consistente en cada<br>
                    punto de contacto digital.
                </p>
                <br>
                <p class="case-text-long text-gray mb-0">
                    La estrategia permitió posicionar a San Pablo Natural como una<br>
                    marca referente en engagement dentro de su categoría, liderando<br>
                    indicadores de interacción frente a competidores y demostrando que<br>
                    una narrativa editorial consistente puede generar comunidades <br>
                    más activas y relevantes.
                </p>

            </div>

        </div>


        <!-- =====================================================
             RESULTADOS
        ====================================================== -->
        <div class="row justify-content-center my-5">

            <div class="col-12 col-md-11">

                <div class="rounded-5 p-4 p-md-5"
                     style="
                        background:#242424;
                     ">

                    <!-- ENCABEZADO RESULTADOS -->
                    <div class="mb-4"
                         style="
                            background:#fff;
                            color:#111;
                            border-radius:50px;
                            width:fit-content;
                            min-width:305px;
                            padding:8px 10px 8px 35px;
                            display:flex;
                            align-items:center;
                            justify-content:space-between;
                            gap:30px;
                         ">

                        <span class="font-mono"
                              style="
                                font-size:1rem;
                                letter-spacing:3px;
                              ">
                            RESULTADOS
                        </span>

                        <span style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:#000;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:#FF4A00;
                            font-size:25px;
                            line-height:1;
                         ">
                            &#x2198;&#xFE0E;
                        </span>

                    </div>

                    <!-- TEXTO RESULTADOS -->
                    <p class="mb-0"
                       style="
                            font-size:clamp(1.2rem, 2vw, 1.7rem);
                            line-height:1.35;
                       ">
                        La estrategia permitió posicionar a <strong>San Pablo Natural</strong> como una marca
                        referente en engagement dentro de su categoría, liderando indicadores de
                        interacción frente a competidores y demostrando que una narrativa
                        editorial consistente puede generar comunidades más activas y relevantes.
                    </p>

                </div>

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


