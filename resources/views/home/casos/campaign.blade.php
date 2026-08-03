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
                        <span class="clientetitulo">CAMPAIGN <br> ARTS </span>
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
                            DISNEY, NETFLIX,<br>
                            PRIME VIDEO, HBO
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Desde hace más de cuatro años colaboramos con algunas de las compañías
                        más influyentes de la industria del entretenimiento, desarrollando
                        proyectos integrales que abarcan desde logo y key art hasta EPKs, social
                        media, press photos y planes de marketing.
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
                        Nuestro trabajo ha acompañado el lanzamiento de producciones icónicas en
                        plataformas como Disney, Netflix, Prime Video y HBO, aportando creatividad,
                        craft y consistencia visual en cada pieza. Más que un entregable, cada
                        proyecto se convierte en una experiencia estratégica que potencia el valor
                        de la producción y conecta con las audiencias correctas.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        Este expertise nos ha consolidado como un socio creativo confiable para grandes
                        estudios y distribuidoras, capaces de traducir historias en imágenes memorables
                        y campañas que trascienden pantallas.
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
