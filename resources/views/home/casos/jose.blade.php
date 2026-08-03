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
                        <span class="clientetitulo">JOSÉ <br> CUERVO </span>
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
                            Producción de<br>
                            Contenido Tequila <br>
                            Centenario
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Para Tequila Centenario desarrollamos una propuesta de creación
                        de contenido premium que combinó estética cuidada, craft visual
                        y un storytelling diseñado para resaltar la botella como hilo
                        conductor de cada pieza. A través de una serie de contenidos
                        digitales con altos valores de producción, logramos transmitir
                        la esencia de la marca y proyectar su sofisticación en plataformas
                        digitales.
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
                        La campaña incluyó también un spot de televisión protagonizado por Guillermo Ochoa,
                        ícono de la Selección Mexicana, quien reforzó el vínculo de Centenario como patrocinador
                        oficial del fútbol nacional. Esta integración permitió enmarcar a la marca dentro de un
                        territorio aspiracional y de pasión deportiva, conectando con los consumidores desde un
                        lugar de orgullo e identidad cultural.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        Con esta combinación de contenido digital y presencia televisiva, consolidamos a Tequila
                        Centenario como una marca con voz actual, relevante y capaz de conectar con sus audiencias
                        a través de narrativas auténticas y de alto impacto.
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
    function show(photo){
        var html = '<center><img src="{{asset("storage/teamimages")}}/'+photo+'" width="78%" alt="" data-bs-dismiss="modal"></center>';
        $("#contentmember").html(html);
    }

</script>
@endsection
