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
                        <span class="clientetitulo">SAN PABLO <br> NATURAL </span>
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
                            Estrategia Social<br>
                            Media y Producción <br>
                            de Contenido
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        San Pablo Natural buscaba consolidar su presencia en digital como un
                        referente en bienestar y salud natural. En Eleven desarrollamos una
                        estrategia de social media <strong>inspirada en el universo zen, el yoga y la
                        vida fit</strong>, transmitiendo una visión de equilibrio y armonía que conectaba
                        con consumidores interesados en un estilo de vida consciente.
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
                        A través de la producción de <strong>contenidos originales con una estética serena y aspiracional</strong>,
                        logramos comunicar de forma clara los beneficios de sus productos y reforzar la confianza
                        en la marca. Durante el tiempo que trabajamos con San Pablo Natural, construimos una narrativa
                        digital que la posicionó como una opción moderna y relevante en el mundo del bienestar.
                    </span>
                </div>
            </div>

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
