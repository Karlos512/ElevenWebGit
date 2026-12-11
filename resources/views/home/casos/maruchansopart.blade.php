
@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    @include('home.casos.banner', [
        'img'      =>  asset('images/casos/maruchansopartbanner.png'),
        'tag'      => 'TAG_Influencer Marketing & Community Building',
        'client'   => 'MARUCHAN',
        'title'    => 'Sopart 2025',
        'category' => 'Influencer Marketing · Community Building · Digital Content'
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
                   <strong>Con Sopart 2025, Maruchan</strong> buscaba
                   consolidar un espacio donde artistas
                   emergentes pudieran compartir su
                   talento y encontrar una plataforma
                   para hacerlo visible. El desafío
                   consistía en acercar la convocatoria
                   a nuevas audiencias sin perder la
                   autenticidad que caracteriza al
                   ecosistema creativo.
                </p>

            </div>


            <!-- COLUMNA DERECHA -->
            <div class="col-12 col-md-6 offset-md-1">

                <!-- TEXTO NARANJA -->
                <p class="case-text-long text-orange mb-4">
                    Diseñamos una estrategia de Influencer Marketing basada en
                    la credibilidad y la conexión genuina. Seleccionamos a cuatro
                    creadores especializados en arte y creatividad —<strong>Andreinart,
                    LTDR, Sofía Castellanos y HablemosArte</strong>— para desarrollar una
                    narrativa orgánica en Instagram y TikTok, integrando la
                    convocatoria dentro de contenidos alineados con el estilo y
                    lenguaje de cada uno.
                </p>

                <!-- TEXTO BLANCO -->
                <p class="case-text-long text-gray mb-0">
                    La campaña se conformó por 8 piezas de contenido,
                    concebidas para explicar la dinámica, inspirar la participación
                    y amplificar su alcance entre nuevas audiencias. La estrategia
                    permitió que SOPART formara parte de conversaciones
                    auténticas dentro de la comunidad creativa, fortaleciendo el
                    posicionamiento de Maruchan como una marca que impulsa
                    el talento emergente.
                </p>

            </div>

        </div>


        <!-- =========================================================
            RESULTADOS
        ========================================================== -->
        <div class="row g-4 my-5">

            <!-- RESULTADO 1 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        314,641 reproducciones orgánicas,
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    superando en <strong>42%</strong> la proyección inicial de 221 mil visualizaciones.
                    </p>

                </div>
            </div>


            <!-- RESULTADO 2 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        14,054 interacciones, con un Engagement Rate de 4.47%.
                    </h3>


                </div>
            </div>


            <!-- RESULTADO 3 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <h3 class="fw-bold mb-3"
                        style="
                            font-size:clamp(2rem, 3vw, 2.7rem);
                            line-height:.95;
                        ">
                        CPV de $0.64
                    </h3>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                    mejorando la eficiencia frente al <strong>$0.97</strong> obtenido en la edición 2024.
                    </p>

                </div>
            </div>

        <!-- RESULTADO 4 -->
            <div class="col-12 col-md-4">
                <div class="card-metrica h-100 rounded-5 p-4 p-md-5"
                    style="background:linear-gradient(135deg, #FF4A00 0%, #FF5151 100%);">

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        <strong>Con el mismo presupuesto que el año anterior, la campaña logró:</strong>
                    </p>

                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.7rem);
                            line-height:1.12;
                    ">
                        <strong>+53%</strong> en reproducciones.
                        <strong>+47%</strong> en interacciones.
                        <strong>+14%</strong> en volumen de contenido (8 vs. 7 publicaciones).
                    </p>

                </div>
            </div>


            <!-- RESULTADO 5 / CONCLUSIÓN -->
            <div class="col-12 col-md-8">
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


                    <!-- TEXTO FINAL -->
                    <p class="mb-0"
                    style="
                            font-size:clamp(1.25rem, 2vw, 1.65rem);
                            line-height:1.;
                    ">
                        Con el mismo presupuesto que la edición anterior, la campaña
                        superó los principales indicadores de desempeño, demostrando
                        que una estrategia basada en la afinidad entre creadores,
                        audiencia y marca puede generar un mayor impacto sin
                        incrementar la inversión.
                    </p>

                </div>
            </div>


        </div>



</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


