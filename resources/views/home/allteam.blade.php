@extends('layouts.provider')
@section('content')
@include('partials.message_module')

@include('home.custom_styles_form')

<section id="team" style="margin-top: 7%; margin-bottom: 10%">
    <div class="container teammaster">

        <div class="row gy-4 pictures mt-5">
            {{-- <div class="col-lg-4 col-md-4 col-sm-6 ">
                <h1>Our<br>
                Team</h1>
                <span>
                    Un colectivo de mentes inquietas que <br>
                    combinan experiencia, visión y pasión. <br>
                    Cada integrante aporta una perspectiva <br>
                    única que se suma al propósito común: <br>
                    <strong>crear ideas que trascienden</strong>.
                </span>
            </div> --}}

            <div class="col-lg-4 mb-4">
                <h1 class="hero-team-title">
                    <span class="text-solid">OUR</span><br>
                    <span class="text-solid">TEAM.</span>
                </h1>
                <blockquote class="team-manifesto mt-4">
                    Un colectivo de mentes inquietas que <br>
                    combinan experiencia, visión y pasión. <br>
                    Cada integrante aporta una perspectiva <br>
                    única que se suma al propósito común: <br>
                    <strong>crear ideas que trascienden</strong>.
                </blockquote>
            </div>


            <div class="col-lg-4 col-md-4 col-6 ">
                <img src="{{asset('images/team/TEAM_TARJETAS_OSCAR1.png')}}" alt="" class="boss">
            </div>
            <div class="col-lg-4 col-md-4 col-6 ">
                <img src="{{asset('images/team/TEAM_TARJETAS_MARCE1.png')}}" alt="" class="boss">
            </div>
        </div>

        <div class="row gy-4 pictures">
            {{--  --}}
            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">ACCOUNTS</span><br>
                    <span class="text-solid">MANAGEMENT</span>
                </h2>
            </div>
            {{--  --}}
            {{-- <div class="col-12">
               <h3>ACCOUNTS <br>
                MANAGEMENT</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM ACCOUNTS MANAGEMENT')
                        <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                            <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                        </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">HUMAN</span><br>
                    <span class="text-solid">RESOURCES</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>HUMAN RESOURCES</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM HUMAN RESOURCES')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">SOCIAL MEDIA</span><br>
                    <span class="text-solid">& CONTENT</span>
                </h2>
            </div>
            {{-- <div class="col-12">
               <h3>SOCIAL MEDIA <br>
                & CONTENT</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM SOCIAL MEDIA & CONTENTS')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">ADMINIS</span><span class="text-solid">TRATION</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>ADMINISTRATION</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM ADMINISTRATION')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">CREA</span><span class="text-solid">TIVE</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>CREATIVE</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM CREATIVE')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">DEVELOPMENT</span><br>
                    <span class="text-solid">& IT</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>DEVELOPMENT & IT</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM DEVELOPMENT & IT')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">PAID </span><span class="text-solid">MEDIA</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>PAID MEDIA</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM PAID MEDIA')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>

            <div class="section-title-wrapper mb-4">
                <span class="section-tag d-block">DEPARTAMENTO</span>
                <h2 class="section-main-title">
                    <span class="text-solid">PUBLIC </span><span class="text-solid">RELATIONS</span>
                </h2>
            </div>
            {{-- <div class="col-12">
                <h3>PUBLIC RELATIONS</h3>
            </div> --}}
            <div class="row">
                @forEach($allmiembros->sortBy('lugar') as $miembro)
                {{-- @forEach($allmiembros as $miembro) --}}
                    @if($miembro->departamento == 'TEAM PUBLIC RELATIONS')
                    <div class="col-lg-3 col-md-3 col-6 mt-3 member-photo">
                        <img src="{{asset('storage/teamimages') }}/{{$miembro->foto}}" data-bs-toggle="modal" data-bs-target="#ModalTeam"  onclick="show('{{$miembro->foto}}')" class="boss" alt="">
                    </div>
                    @endif
                @endforEach
            </div>
        </div>
    </div>
</section>

@include('modals.teameleven')
@include('modals.avisoprivacidad')
@include('modals.terminosycondiciones')

@endsection

@section('scripts')
<script>
    function show(photo){
        var html = '<center><img src="{{asset("storage/teamimages")}}/'+photo+'" width="90%" alt="" data-bs-dismiss="modal"></center>';
        $("#contentmember").html(html);
    }

</script>
@endsection
