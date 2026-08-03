<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Post extends Controller
{
    public function index (){
        return view('admin.newpost');
    }

    public function list_post(){
        return view('admin.listpost');
    }

    public function edit_post($id){
        return view('admin.editpost')->with(compact('id'));
    }
}