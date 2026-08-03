<?php

namespace App\Livewire;

use App\Models\Post;
use App\Services\TranslatorService;
use Livewire\Component;
use Livewire\WithPagination;

class Listpost extends Component
{
    use WithPagination;
    public
    $successMessage='',
    $failMessage='',
    $listtipo,
    $tipo='',
    $id_post,
    $postname,
    $titulo,
    $resumen,
    $articulo,
    $portada,
    $img1,
    $img2,
    $idioma;

    public function listtipo()
    {
        $this->resetPage();
    }

    public function render()
    {

        // $post = Post::query()
        // ->when($this->tipo, function($query){
        //     $query->where('tipo',$this->tipo);
        // })->paginate(10);

        // $post = Post::query()
        // // ->where('idioma', 'es')
        // ->when($this->tipo, function($query){
        //     $query->where('tipo', $this->tipo);
        // })
        // ->with('versiones')
        // ->paginate(10);

        $post = Post::query()
            ->whereIn('id', function($query) {
                $query->selectRaw('MIN(id)')
                    ->from('post')
                    ->groupBy('slug');
            })
            ->when($this->tipo, function($query){
                $query->where('tipo', $this->tipo);
            })
            ->with('versiones')
            ->paginate(10);

        return view('livewire.listpost')->with(compact('post'));

    }

    public function delete($id){
        $post = Post::findOrFail($id);
        if($post->delete()){
            $this->successMessage = 'Post Eliminado Exitosamente';
        }else{
            $this->failMessage = 'Ocurrio un problema al eliminar';
        }
    }

    public function changeLanguage($id, $lang){
        $this->id_post = $id;
        $this->informacion = Post::where('id', $id)->first();

        $traductor = new TranslatorService();

        if ($lang == 'en') {

            $this->titulo= $traductor->translate($this->informacion->titulo,'en');
            $this->resumen = $traductor->translate($this->informacion->resumen,'en');
            $this->articulo = $traductor->translate($this->informacion->articulo,'en');
            $this->tipo = $traductor->translate($this->informacion->tipo,'en');
            $this->idioma = 'en';

            $this->guardarTraduccion();

        }elseif ($lang == 'pt') {

            $this->titulo= $traductor->translate($this->informacion->titulo,'PT');
            $this->resumen = $traductor->translate($this->informacion->resumen,'PT');
            $this->articulo = $traductor->translate($this->informacion->articulo,'PT');
            $this->tipo = $traductor->translate($this->informacion->tipo,'PT');
            $this->idioma = 'pt';

            $this->guardarTraduccion();

        }elseif ($lang == 'es') {

            $this->titulo= $traductor->translate($this->informacion->titulo,'ES');
            $this->resumen = $traductor->translate($this->informacion->resumen,'ES');
            $this->articulo = $traductor->translate($this->informacion->articulo,'ES');
            $this->tipo = $traductor->translate($this->informacion->tipo,'ES');
            $this->idioma = 'es';

            $this->guardarTraduccion();

        }

    }

    public function translatePost($id, $lang){
        
        $this->id_post = $id;
        $this->informacion = Post::where('id', $id)->first();

        $languages = ["en", "es", "pt"];

        $traductor = new TranslatorService();

        foreach ($languages as $currentLang) {
            if ($currentLang === $lang) continue;
                try {

                    Post::updateOrCreate(
                        [
                            'slug' => $this->informacion->slug,
                            'idioma' => $currentLang
                        ],
                        [
                            'titulo' => $traductor->translate($this->informacion->titulo, $currentLang),
                            'resumen' => $traductor->translate($this->informacion->resumen, $currentLang),
                            'articulo'=> $traductor->translate($this->informacion->articulo, $currentLang),
                            'portada'=>$this->informacion->portada,
                            'ilustracion1'=>$this->informacion->ilustracion1,
                            'ilustracion2'=>$this->informacion->ilustracion2,
                            'tipo' => $this->informacion->tipo,
                        ]
                    );

                }catch (Exception $e) {
                    error_log($e->getMessage());
                }
        }

    }

    public function guardarTraduccion(){

        // if ($this->idioma == 'en') {
        //     $lang = 'Ingles';
        // }elseif($this->idioma == 'es') {
        //     $lang = 'Español';
        // }elseif($this->idioma == 'pt') {
        //     $lang = 'Portugues';
        // }

        // if(Post::create([
        //     'slug' => $this->informacion->slug,
        //     'titulo' =>$this->titulo,
        //     'resumen' =>$this->resumen,
        //     'articulo'=>$this->articulo,
        //     'portada'=>$this->informacion->portada,
        //     'ilustracion1'=>$this->informacion->ilustracion1,
        //     'ilustracion2'=>$this->informacion->ilustracion2,
        //     'tipo' => $this->informacion->tipo,
        //     'idioma' => $this->idioma,
        // ])){
        //     $this->successMessage = 'Traduccion a '. $lang .' completada';
        // }else{
        //     $this->failMessage = 'Algo Fallo';
        // }

    }

}