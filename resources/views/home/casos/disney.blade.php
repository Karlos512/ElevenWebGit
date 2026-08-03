@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

<section id="team" style="margin-top: -4%; margin-bottom: 10%">
    <div class="container teammaster">

        <div class="row gy-4 pictures mt-5">
            <div class="col-lg-8 col-md-8 col-sm-12"></div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="row">
                    <div class="col-10">
                        <span class="clientetitulo">DISNEY </span>
                    </div>
                    <div class="col-2">
                        <img src="{{asset('images/team/rowteam.png')}}" alt="" id="arrowcaso">
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span class="campanatitulo">
                        <strong>
                            Soy<br>
                            Tu Fan
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Diez años después de haberse convertido en un fenómeno cultural, <strong>Soy tu Fan</strong>
                        regresó en formato cinematográfico con una historia que retomaba la vida de
                        Nico, Charlie y el resto de los personajes que marcaron a toda una generación.
                        Para este esperado lanzamiento, en Eleven fuimos responsables de diseñar la
                        <strong>estrategia visual y digital</strong> que acompañó a la película, creando un ecosistema
                        de piezas que conectaron con los fans de siempre y con nuevas audiencias.
                    </span>
                </div>

            </div>
            <div class="col-lg-2 col-md-4 col-sm-6"></div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="right">
                    <center>
                        <img src="{{ asset('images/casos/efecto3.png') }}" alt="" width="80%">
                    </center>

                    <span>
                        Trabajamos desde la <strong>conceptualización creativa hasta el shooting final
                        con los actores</strong> para dar vida a los character banners de cada protagonista,
                        mostrando cómo habían evolucionado sus historias, además del poster principal
                        que consolidó la identidad visual del estreno. Complementamos la campaña con
                        un contenido especial estilo carpool, donde los actores revivieron la icónica
                        canción de la serie, generando nostalgia y engagement inmediato en redes sociales.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        Con esta propuesta, logramos que el lanzamiento digital de Soy tu Fan – La Película
                        se convirtiera en una conversación masiva, reforzando el legado de la franquicia
                        y demostrando la capacidad de Eleven para diseñar experiencias que van más allá de
                        la promoción: verdaderos reencuentros emocionales entre personajes y audiencias.
                    </span>
                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-sm-6"></div>

            <div class="col-lg-5 col-md-4 col-sm-6 "></div>

        </div>

        <div class="row gy-4 pd-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/disney1.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 pd-5">
            <div class="col-lg-6 col-md-6 galery disney2">
                <img src="{{ asset('images/casos/disney2.png') }}" class="disneypic" alt="">
            </div>
            <div class="col-lg-6 col-md-6 galery disney3">
                <img src="{{ asset('images/casos/disney3.png') }}" class="disneypic" alt="">
            </div>
        </div>

        <div class="row gy-4 pd-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/disney4.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row mt-5">
            <center>
               <div class="col-12"><a href="{{ route('clientes-eleven') }}" class="boton liquid">Regresar</a></div>
            </center>
        </div>

    </div>
</section>

@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
</script>
@endsection
