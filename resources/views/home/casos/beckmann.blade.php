@extends('layouts.provider')
@section('content')
@include('partials.message_module')

<div class="case-detail-page bg-black text-white pb-5 mt-c5">

    <!-- 2. HERO DE IMAGEN PRINCIPAL (ANCHO COMPLETO / BORDES RECTOS) -->
    <div class="case-hero-image-wrapper mb-5 px-3 px-md-4">
        <img src="{{ asset('images/casos/casos.png') }}" alt="PEPSI LEGACY Caso de Éxito" class="case-hero-img">
    </div>

    <div class="container max-w-7xl mx-auto px-3 px-md-4">

        <!-- 3. BLOQUE INFORMATIVO (2 COLUMNAS) -->
        <div class="row my-5 py-md-4">

            <!-- Columna Izquierda: Títulos y Datos Rápidos -->
            <div class="col-12 col-md-5 pe-md-5 mb-4 mb-md-0">

                <!-- Badge pill con borde -->
                <div class="mb-4">
                    <span class="tag-pill font-mono extra-small text-orange">
                        TAG_ Brand Strategy & Creative Platforms
                    </span>
                </div>

                <h1 class="case-detail-title text-uppercase fw-black mb-3">
                    DR. BECKMANN
                </h1>

                <h3 class="case-detail-subtitle fw-bold mb-3">
                    Social Media & Brand Content (2023–2026)
                </h3>

                <div class="case-tags font-mono text-orange mb-4 extra-small">
                    Brand Strategy · Social Media · Content Creation · Art Direction
                </div>

                <p class="case-text-short text-gray">
                    Las categorías tradicionales también pueden convertirse en referentes digitales cuando encuentran una forma relevante de conectar con las personas. La consistencia no solo fortalece una marca; también construye comunidad.
                </p>

                <p class="case-text-short text-gray">
                    Desde 2023, Eleven acompaña a Dr. Beckmann en la evolución de su comunicación digital, desarrollando una estrategia de Social Media enfocada en transformar una categoría altamente funcional en una conversación cercana, útil y alineada con el día a día de las personas.
                </p>
            </div>

            <!-- Columna Derecha: Texto Descriptivo Extenso -->
             <div class="col-12 col-md-6 ps-md-5">
                <div class="d-none d-md-block" style="height: 330px;"></div>
                    <p class="case-text-long text-gray mb-4">
                        A través de una estrategia editorial y una dirección creativa consistente, desarrollamos una presencia digital basada en contenido educativo, demostraciones de producto, tendencias y formatos de entretenimiento adaptados a cada plataforma. La evolución constante del contenido permitió fortalecer la identidad de la marca y responder al comportamiento de sus audiencias.
                    </p>

                    <p class="case-text-long text-gray">
                        La estrategia evolucionó de manera continua entre 2023 y 2025, incorporando nuevos formatos, fortaleciendo la identidad visual de la marca y optimizando el contenido para responder a la dinámica propia de cada red social.
                    </p>
            </div>

        </div>


        <!-- RESULTADOS -->
        <div class="container max-w-7xl mx-auto px-3 px-md-4">

            <!-- CARD SUPERIOR -->
            <div class="row mb-4">

                <div class="col-12 col-md-6">

                    <div class="p-4 p-md-5"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <p class="mb-0">
                            Durante el periodo 2023–2025, la estrategia impulsó un
                            crecimiento sostenido en las principales plataformas
                            digitales de la marca:
                        </p>

                    </div>

                </div>

            </div>


            <!-- TRES CARDS CENTRALES -->
            <div class="row g-3 g-md-4 mb-4">

                <!-- INSTAGRAM -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            Instagram
                        </h3>

                        <p class="mb-1">
                            <strong>+24%</strong> en seguidores.
                        </p>

                        <p class="mb-1">
                            <strong>+13%</strong> en interacciones.
                        </p>

                        <p class="mb-0">
                            • Incremento constante en alcance y engagement,
                            fortaleciendo la relación con la comunidad.
                        </p>

                    </div>

                </div>


                <!-- TIKTOK -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            TikTok
                        </h3>

                        <p class="mb-1">
                            <strong>+64%</strong> en seguidores.
                        </p>

                        <p class="mb-1">
                            <strong>+541%</strong> en alcance.
                        </p>

                        <p class="mb-1">
                            <strong>+1,479%</strong> en interacciones.
                        </p>

                        <p class="mb-1">
                            <strong>+2,052%</strong> en Engagement Rate
                            respecto al periodo anterior.
                        </p>

                    </div>

                </div>


                <!-- FACEBOOK -->
                <div class="col-12 col-md-4">

                    <div class="p-4 p-md-5 h-100"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <h3 class="fw-bold mb-2">
                            Facebook
                        </h3>

                        <p class="mb-0">
                            • Crecimiento de la comunidad hasta superar los
                            <strong>238 mil seguidores</strong>, consolidando la
                            presencia histórica de la marca y manteniendo altos
                            niveles de interacción con su audiencia.
                        </p>

                    </div>

                </div>

            </div>


            <!-- CARD INFERIOR DERECHA -->
            <div class="row">

                <div class="col-12 col-md-6 offset-md-6">

                    <div class="p-4 p-md-5"
                        style="
                            border: 1px solid #FF4A00;
                            border-radius: 38px;
                        ">

                        <span class="font-mono extra-small d-block mb-4"
                            style="color: #FF4A00;">
                            RESULTADOS
                        </span>

                        <p class="mb-0">
                            El proyecto demuestra cómo una estrategia sostenida en el
                            tiempo puede transformar una categoría funcional en una
                            comunidad digital activa y relevante.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- Banner -->
        <div class="case-card-wrapper my-5">
            <img src="{{ asset('images/casos/Frame 23.png') }}" alt=" Dr. Beckman" class="case-card-img" loading="lazy" decoding="async">
        </div>



    </div>



    </div>
</div>


@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection


