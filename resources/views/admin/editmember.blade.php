@extends('layouts.provider')
@section('content')
@include('partials.message_module')

{{-- --------------------------------------- --}}
<center><div class="card col-8" style="margin-top: 6rem !important">

    <div class="card-header text-center">
      EDITAR INTEGRANTE
    </div>

    <div class="card-body">
        @livewire('editmember', ['id' =>  $id  ])
    </div>

  </div></center>
{{-- --------------------------------------- --}}
@endsection


