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
                        <span class="clientetitulo">LIVERPOOL </span>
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
                            Cliente<br>
                            Consentido
                        </strong>
                    </span>
                    <br> <br>
                    <span>
                        <strong>Liverpool</strong> lanzó su nuevo plan de lealtad con el objetivo de
                        reconocer y premiar la preferencia de sus clientes. En Eleven
                        fuimos responsables de diseñar y producir la campaña
                        integral de lanzamiento, construida alrededor del concepto
                        “Ser cliente consentido tiene recompensas”, que comunica
                        de forma clara y atractiva la esencia del programa:
                        beneficios exclusivos a la medida de cada usuario.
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
                        Para transmitirlo, desarrollamos piezas audiovisuales animadas que
                        explicaban de manera sencilla, dinámica y visualmente impactante
                        cómo funciona el programa y las recompensas que lo integran.
                        Con una propuesta creativa vibrante y un storytelling cercano,
                        logramos conectar con los usuarios mostrando cómo ser parte de
                        Cliente Consentido transforma su experiencia de compra, ofreciendo
                        desde beneficios personalizados hasta experiencias únicas que fortalecen
                        el vínculo emocional con la marca.
                    </span>
                </div>
            </div>

            <div class="col-lg-5 col-md-4 col-sm-6 ">
                <div class="left">
                    <span>
                        De esta forma, consolidamos el lanzamiento del programa como un diferenciador
                        clave en el mercado de retail, posicionando a Liverpool como referente en
                        innovación y cercanía con sus clientes.
                    </span>
                </div>

            </div>

            <div class="col-lg-2 col-md-4 col-sm-6"></div>

            <div class="col-lg-5 col-md-4 col-sm-6 "></div>

        </div>

        <div class="row gy-4 pd-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/liver1.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 pd-5">
            <div class="col-12">
                <center><img src="{{ asset('images/casos/liver2.png') }}" alt=""></center>
            </div>
        </div>

        <div class="row gy-4 pd-5">
            <div class="col-lg-4 col-md-4 galery pic3">
                <img src="{{ asset('images/casos/liver3.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery pic4">
                <img src="{{ asset('images/casos/liver4.png') }}" alt="">
            </div>
            <div class="col-lg-4 col-md-4 galery pic5">
                <img src="{{ asset('images/casos/liver5.png') }}" alt="">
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
