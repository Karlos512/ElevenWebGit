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
                        <span class="clientetitulo">RDO </span>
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
                            Estrategia Social<br>
                            Media y Producción <br>
                            de Contenido
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        Ricitos de Oro es una de las marcas más queridas por las familias
                        mexicanas, reconocida por su cercanía y confianza en el cuidado de
                        los bebés. En Eleven diseñamos una estrategia de social media que
                        reforzó ese vínculo emocional, convirtiendo la comunicación digital
                        en un espacio donde los padres encuentran no solo productos, sino
                        también compañía y apoyo en la crianza.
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
                        A través de contenidos cálidos, visualmente cuidados y con un tono lleno
                        de ternura, construimos una narrativa que transmitía apapacho y seguridad.
                        Cada publicación mostraba cómo la marca acompaña las rutinas diarias de los
                        más pequeños, fortaleciendo la percepción de Ricitos de Oro como un aliado
                        confiable en las primeras etapas de la vida.
                    </span>
                </div>
            </div>

        </div>

        <div class="row gy-4 mt-5">
            <div class="col-lg-4 col-md-4 galery">
                <img src="{{ asset('images/casos/rdo1.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/rdo2.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/rdo3.png') }}" alt="">
            </div>
        </div>

        <div class="row gy-4 mt-2">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/rdo4.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 mt-2">
            <div class="col-lg-4 col-md-4 galery">
                <img src="{{ asset('images/casos/rdo5.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/rdo6.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery ">
                <img src="{{ asset('images/casos/rdo7.png') }}" alt="">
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
