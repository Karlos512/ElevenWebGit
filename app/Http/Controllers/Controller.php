<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Member;
use App\Models\Post;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function home(){
        $postModel = new Post();
        $posts = $postModel::get();

        $miembrosModel = new Member();
        // $miembros = $miembrosModel::get()->orderBy('lugar', 'ASC');
        // $miembros = Member::select('id','nombre','materno','paterno','lugar')->orderBy('lugar', 'ASC');
        $miembros = Member::orderBy('lugar', 'ASC')->get();



        return view('home.home')->with(compact('miembros','posts'));
    }

    // team
    public function teameleven(){
        $miembrosModel = new Member();
        $allmiembros = Member::orderBy('lugar', 'ASC')->get();
        return view('home.allteam')->with(compact('allmiembros'));
    }

    // blog
    public function blogeleven(){
        $postModel = new Post();
        $posts = $postModel::get();
        return view('home.blog')->with(compact('posts'));
    }

    // services
    public function serviceseleven(){
        // $miembrosModel = new Member();
        // $allmiembros = Member::orderBy('lugar', 'ASC')->get();
        return view('home.services');
    }

    // casos de exito
    public function clienteseleven(){
        // return view('home.casosexito');
        return view('home.clientes');

    }

    // public function viewpost($idpost){
    //     $post = Post::where('id',$idpost)->first();
    //     return view('home.post')->with(compact('post'));
    // }

    public function viewpost($slug){
        // $post = Post::where('id',$idpost)->first();
        // $locate = session('locale');
        $locate = app()->getLocale();
        $multiClause   = array('slug'=> $slug, 'idioma' => $locate);

        $post = Post::where($multiClause)->first();

        return view('home.post')->with(compact('post'));
    }

    public function viewclient($cliente){

        if ($cliente == 'ekco') {
            return view('home.casos.ecko');
        }elseif ($cliente == 'liverpool') {
            return view('home.casos.liverpool');
        }elseif ($cliente == 'pepsi_legacy'){
            return view('home.casos.pepsi120');
        }elseif ($cliente == 'disney') {
            return view('home.casos.disney');
        }elseif ($cliente == 'rdo') {
            return view('home.casos.rdo');
        }elseif ($cliente == 'san-pablo-natural') {
            return view('home.casos.sanpablo');
        }elseif ($cliente == 'capent') {
            return view('home.casos.capent');
        }elseif ($cliente == 'campaign-arts') {
            return view('home.casos.campaign');
        }elseif ($cliente == 'jose-cuervo') {
            return view('home.casos.jose');
        }elseif ($cliente == 'dr-beckmann') {
            return view('home.casos.beckmann');
        }elseif ($cliente == 'pepsi-black') {
            return view('home.casos.pepsiblack');
        }elseif ($cliente == 'pepsi-120') {
            return view('home.casos.pepsi120');
        }elseif ($cliente == 'maruchan-sopart') {
            return view('home.casos.maruchansopart');
        }elseif ($cliente == 'maruchan-academia') {
            return view('home.casos.maruchanacademia');
        }elseif ($cliente == 'accesosalud'){
            return view('home.casos.accesosalud');
        }elseif ($cliente == 'entertainment'){
            return view('home.casos.entertainment');
        }




    }
}