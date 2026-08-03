<?php

namespace App\Http\Middleware;

use Closure;
// use Session;

use Symfony\Component\HttpFoundation\Response;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;


class setLocale{
    // public function handle(Request $request, Closure $next): Response{

    //     // $locale = $request->route('locale');

    //     if(session()->has('locate')){
    //         // App::setlocale(session()->get('locale'));
    //         App::setLocale(session()->get('locale'));

    //         // app()->setlocale(session()->get('locale'));
    //     }



    //     // if (in_array($locale, ['en', 'es'])) {
    //     //     App::setLocale($locale);
    //     // } else {
    //     //     return redirect('/es' . $request->getRequestUri());
    //     // }

    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next){
        $locale = $request->route('locale');

        if (in_array($locale, ['en', 'es'])) {
            App::setLocale($locale);
        } else {
            return redirect(app()->getLocale() . '/' . $request->path());
        }

        return $next($request);
    }
}