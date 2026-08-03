<?php

namespace App\Livewire;

use Livewire\WithFileUploads;
use Livewire\Component;
use App\Models\Post;

class Newpost extends Component
{

    use WithFileUploads;

    public
    $postname,
    $slug,
    $titulo,
    $resumen,
    $articulo,
    $portada,
    $img1,
    $img2,
    $tipo;
    // $idioma;

    public $successMessage = '';

    // public function render(){
    //     $marcasModel = new marcas();

    //     $listado = $marcasModel::get();
    //     return view('livewire.wizardformulario')->with(compact('listado'));
    // }

    public function render()
    {
        return view('livewire.newpost');
    }


    public function submitForm(){

        $this->validate([
            'slug' => 'required',
            'titulo' =>'required',
            'resumen' => 'required',
            'articulo'=>'required',
            'portada'=>'required',
            'img1'=>'required',
            'img2'=>'required',
            'tipo'=>'required',
            'idioma'=>'required',
        ]);

        $this->postname = str_replace(" ","_", $this->titulo);
        $this->postname = strtolower($this->postname);
        $this->postname = $this->eliminar_acentos($this->postname);

        $portada_post = 'post_'.$this->postname.'_'.$this->portada->getClientOriginalName();
        $img1_post = 'img1_'.$this->postname.'_'.$this->img1->getClientOriginalName();
        $img2_post = 'img2_'.$this->postname.'_'.$this->img2->getClientOriginalName();

        if(
            $this->portada->storeAs( '/',$portada_post,'postsimages') &&
            $this->img1->storeAs( '/',$img1_post,'postsimages') &&
            $this->img2->storeAs( '/',$img2_post,'postsimages')
            ){

            Post::create([
                'slug' =>$this->slug,
                'titulo' =>$this->titulo,
                'resumen' =>$this->resumen,
                'articulo'=>$this->articulo,
                'portada'=>$portada_post,
                'ilustracion1'=>$img1_post,
                'ilustracion2'=>$img2_post,
                'tipo' => $this->tipo,
                'idioma' => $this->idioma,
            ]);

        }

        $this->successMessage = 'Post Guardado Exitosamente';

        $this->clearForm();

    }


    public function eliminarEspacios(){

    }

    function eliminar_acentos($cadena){

		$cadena = str_replace(
		array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
		array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
		$cadena
		);

		$cadena = str_replace(
		array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
		array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
		$cadena );

		$cadena = str_replace(
		array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
		array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
		$cadena );

		$cadena = str_replace(
		array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
		array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
		$cadena );

		$cadena = str_replace(
		array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
		array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
		$cadena );

		$cadena = str_replace(
		array('Ñ', 'ñ', 'Ç', 'ç'),
		array('N', 'n', 'C', 'c'),
		$cadena
		);

		return $cadena;
	}

    public function clearForm(){
        $this->titulo = '';
        $this->resumen = '';
        $this->articulo = '';
        $this->portada = '';
        $this->img1 = '';
        $this->img2 = '';
        $this->tipo = 1;
    }
}