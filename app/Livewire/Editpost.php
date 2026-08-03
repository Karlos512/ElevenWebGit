<?php

namespace App\Livewire;

use Livewire\WithFileUploads;
use App\Models\Post;
use Livewire\Component;

class Editpost extends Component
{
    use WithFileUploads;

    public
    $id_post,
    $slug,
    $postname,
    $titulo,
    $resumen,
    $articulo,
    $portada,
    $img1,
    $img2,
    $tipo,
    $idioma;

    public function mount($id)
    {
        $this->id_post = $id;
        $this->informacion = Post::where('id', $id)->first();
        $this->slug=$this->informacion->slug;
        $this->titulo=$this->informacion->titulo;
        $this->resumen = $this->informacion->resumen;
        $this->articulo = $this->informacion->articulo;
        $this->portada = $this->informacion->portada;
        $this->img1 = $this->informacion->ilustracion1;
        $this->img2 = $this->informacion->ilustracion2;
        $this->tipo = $this->informacion->tipo;
        $this->idioma = $this->informacion->idioma;
    }

    public function render()
    {

        return view('livewire.editpost');

    }

    public function submitForm(){

        $this->validate([
            'titulo' =>'required',
            'resumen' => 'required',
            'articulo'=>'required',
            'portada'=>'required',
            'img1'=>'required',
            'img2'=>'required',
            'tipo'=>'required',
        ]);

        $this->postname = str_replace(" ","_", $this->titulo);
        $this->postname = strtolower($this->postname);
        $this->postname = $this->eliminar_acentos($this->postname);

        if(!(is_string($this->portada))){
            $portada_post = 'post_'.$this->postname.'_'.$this->portada->getClientOriginalName();
            $this->portada->storeAs( '/',$portada_post,'postsimages');
        }else{
            $portada_post = $this->portada;
        }

        if(!(is_string($this->img1))) {
            $img1_post = 'img1_'.$this->postname.'_'.$this->img1->getClientOriginalName();
            $this->img1->storeAs( '/',$img1_post,'postsimages');
        }else{
            $img1_post = $this->img1;
        }

        if(!(is_string($this->img2))) {
            $img2_post = 'img2_'.$this->postname.'_'.$this->img2->getClientOriginalName();
            $this->img2->storeAs( '/',$img2_post,'postsimages');
        }else{
            $img2_post = $this->img2;
        }


        $datos=[
            'slug' => $this->slug,
            'titulo' =>$this->titulo,
            'resumen' =>$this->resumen,
            'articulo'=>$this->articulo,
            'portada'=>$portada_post,
            'ilustracion1'=>$img1_post,
            'ilustracion2'=>$img2_post,
            'tipo' => $this->tipo,
            'idioma' => $this->idioma
        ];

        $current_post = Post::find($this->id_post);
        if($current_post->update($datos)){
            $this->successMessage = 'Post guardado Exitosamente';
            return redirect()->to('/panel/lista-post');
        }else{
            $this->successMessage = 'Algo salio mal, intenta de nuevo';
        }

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


}