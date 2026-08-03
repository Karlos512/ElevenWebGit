@extends('layouts.provider')
@section('content')
<div class="row mt-80 mt-5" id="divPerfilHeader">
    <div class="col-1"></div>
    <div class="col-xs-4 col-4">
        {{-- <p>Bienvenido <strong>@auth {{ Auth::user()->username }} @endauth</strong></br></p> --}}
    </div>
    <div class="col-1"></div>
 </div>

 <div class="row">
     <div class="col-12">
         <h2 class="text-center">Login</h2>
     </div>
 </div>
<br>

<div class="row">
   <div class="col-3"></div>
   <div class="col-6">
   <form action="{{ route('inicia-sesion') }}" method="POST" enctype="multipart/form-data">
    @csrf
     <div class="form-group mt-3">
       <label for="user"><o>Usuario:</o></label>
       <input type="text" name='user' class="form-control">
       <br>
       <label for="password"><o>Contraseña:</o></label>
       <input type="password" name='password' class="form-control">
     </div>

     <div class="form-group text-center mt-5 mb-5">
       <button type="submit" class="btn btn-success">Entrar</button>
     </div>
   </form>
   </div>
   <div class="col-3"></div>
 </div>


 <div class="row ">
   <div class="col-12 text-center mb-5">
     <a href="#" class="end-0 btn btn-outline-secondary" id="">
       Volver
     </a>
   </div>
 </div>
@endsection

