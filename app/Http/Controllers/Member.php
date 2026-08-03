<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Member extends Controller
{
    public function new_member (){
        return view('admin.newmember');
    }

    public function list_members(){
        return view('admin.listmembers');
    }

    public function edit_member($id){
        return view('admin.editmember')->with(compact('id'));
    }
}