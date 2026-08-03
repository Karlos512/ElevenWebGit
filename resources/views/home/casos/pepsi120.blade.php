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
                            Campaña 120 <br>
                            años de Pepsi
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Para celebrar los 120 años de Pepsi desarrollamos la campaña Pepsi Legacy,
                        una propuesta creativa y audiovisual que recorrió la evolución de la marca
                        a lo largo del tiempo. En Eleven diseñamos y producimos contenidos que,
                        a través de distintas técnicas y estilos visuales, mostraban cómo Pepsi
                        ha acompañado a diferentes generaciones, adaptándose a cada época sin
                        perder su esencia.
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
                        Cada pieza representó un capítulo de esta historia, fusionando recursos gráficos
                        contemporáneos con estéticas retro para reflejar la transformación de Pepsi en
                        cultura, estilo de vida y tendencias globales. Esta narrativa multiformato se
                        desplegó en social media y plataformas digitales, generando conversación y
                        orgullo de marca en torno a un aniversario histórico.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        El resultado fue una campaña que no solo celebró el pasado, sino que también
                        reafirmó el papel de Pepsi como un ícono en constante evolución, logrando
                        reconocimiento internacional al ser finalista en el Festival de Medios de Miami.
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
