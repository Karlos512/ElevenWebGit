<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ asset('css/404.css') }}" rel="stylesheet">
    <title>404</title>
</head>
<body>
    <center>
        <div class="card col-8 mt-5 mb-5">

            <div class="card-header text-center">
                <img src="{{ asset('images/home/logo2.png') }}" alt="">
            </div>

            <div class="card-body">

                <p class="msg1">Houston,<br>
                <strong>tenemos un 404</strong></p>

                <p class="msg2">Esta página todavía está en modo
                "proceso creativo".</p>

                <p class="msg2"><strong>Pero hey, no te vayas:</strong> las mejores
                ideas están en otras secciones.</p>

                <div class="btn-mov">
                    <a href="{{ route('home')}}"><button class="btn btn-lg mt-3 btnhome" type="button">Vuelve al Home</button></a>
                    <a href="{{ route('home') }}/#clients"><button class="btn btn-lg mt-3 btntrabajo" type="button">Descubre nuestro trabajo</button></a>
                </div>

            </div>

        </div>

        <div class="btn-desktop">
            <a href="{{ route('home')}}"><button class="btn btn-lg mt-3 btnhome" type="button">Vuelve al Home</button></a>
            <a href="{{ route('home') }}/#clients"><button class="btn btn-lg mt-3 btntrabajo" type="button">Descubre nuestro trabajo</button></a>
        </div>

    </center>
</body>
</html>
