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
                    <div class="col-11">
                        <span class="clientetitulo">MARUCHAN <br></span>
                    </div>
                    <div class="col-1">
                        <img src="{{asset('images/team/rowteam.png')}}" alt="" id="arrowcaso">
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span class="campanatitulo">
                        <strong>
                            Academia del<br>
                            Antojo 2025
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        La Academia del Antojo es una de las iniciativas más creativas de Maruchan
                        para acercarse a la comunidad estudiantil, ofreciendo una dinámica digital
                        que mezcla conocimiento, entretenimiento y recompensas reales. En Eleven
                        diseñamos la estrategia de influencers que amplificó la campaña, logrando
                        que el “Salón de Clases 3ºC” se convirtiera en un fenómeno cultural entre
                        los jóvenes y conectara de manera auténtica con su vida cotidiana.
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
                        La dinámica se construyó como una experiencia educativa y lúdica donde los
                        estudiantes podían participar semana a semana para convertirse en ganadores
                        de un “domingo”, incentivo económico que busca apoyarlos a continuar sus
                        estudios y reconocer su esfuerzo académico. A través de contenidos breves
                        en TikTok e Instagram, los creadores seleccionados explicaron de forma clara
                        las bases de participación, motivaron la constancia y reforzaron la relevancia
                        del programa.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        Gracias a esta estrategia de amplificación, la campaña alcanzó resultados
                        significativamente superiores a la edición anterior, consolidando a Academia
                        del Antojo como un espacio donde el entretenimiento se une con el apoyo real a
                        los estudiantes, y reafirmando a Maruchan como una marca comprometida con la
                        innovación y la comunidad juvenil en México.
                    </span>
                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-sm-6"></div>

            <div class="col-lg-5 col-md-4 col-sm-6 "></div>

        </div>

        <div class="row gy-4 mt-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/sanpablo1.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 mt-2">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/sanpablo2.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 mt-2">
            <div class="col-lg-4 col-md-4 galery">
                <img src="{{ asset('images/casos/sanpablo3.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/sanpablo4.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/sanpablo5.png') }}" alt="">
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
