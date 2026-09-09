<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class PostModule extends Component
{
    public $position=0, $recientes, $size, $filtro='', $activo, $locate, $multiClause;

    public function mount(){
        $this->locate = session('locale');

        $this->recientes = Post::where('idioma',$this->locate)->latest()->take(10)->get();
    }

    public function hydrate(){
        $this->locate = session('locate');
    }

    public function render()
    {

        $this->locate = session('locale');
        if ($this->locate == '') {
            $this->locate = 'es';
        }
        $this->multiClause   = array('tipo'=> $this->filtro, 'idioma' => $this->locate);


        $this->recientes = Post::query()
        ->where('idioma', $this->locate)
        ->when($this->filtro, function($query) {
        $query->where($this->multiClause);
        })->latest()->take(10)->get();

        if ($this->recientes->isEmpty()) {
            $this->recientes = [];
        } else {
            $this->recientes;
        }

        $this->size = sizeof($this->recientes);

        if ($this->size > 0) {
            $nota = $this->recientes[$this->position];
            // $this->size = sizeof($this->recientes);
            $current = $this->position + 1;
        }else{
            $current = 0;
            $nota = [];
        }

        return view('livewire.post-module')->with(compact('nota','current'));
    }

    public function incrementar(){
        // $this->size = sizeof($this->recientes);

        $this->position++;
        if ($this->position >= $this->size) {
            $this->position = 0;
        }
    }

    public function cambiar($site){
        $this->position = $site;
        // $this->current_note = Post::where('id', $id)->first();
    }

    public function filtra($item){
        $this->filtro = $item;
    }
}