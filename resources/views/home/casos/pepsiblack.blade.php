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
                        <span class="clientetitulo">PEPSI <br></span>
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
                            Pepsi Black
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Pepsi Black buscaba reforzar su posicionamiento entre los jóvenes con
                        una campaña digital audaz, que hablara en su propio lenguaje y en los
                        espacios donde viven sus pasiones. En Eleven diseñamos la estrategia,
                        creatividad y desarrollo de contenidos para social media y campaña digital,
                        creando una narrativa dinámica y relevante que conectara directamente
                        con las nuevas generaciones.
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
                        Además de la estrategia digital, produjimos contenidos in situ en festivales,
                        donde los propios asistentes se convirtieron en portavoces de la marca. A
                        través de entrevistas y piezas audiovisuales espontáneas, los usuarios
                        compartieron lo que Pepsi Black significa para ellos, convirtiendo la experiencia
                        en un movimiento auténtico y participativo.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        Con esta combinación de storytelling digital y presencia en vivo, logramos amplificar
                        la voz de los consumidores y consolidar a Pepsi Black como una marca vibrante, cercana
                        y alineada con la energía cultural de su público.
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
