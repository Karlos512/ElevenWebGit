<?php

namespace App\Livewire;

use Livewire\WithFileUploads;
use Livewire\Component;
use App\Models\Member;

class Newmember extends Component
{
    use WithFileUploads;

    public
    $nombre,
    $paterno,
    $materno,
    $foto,
    $depto,
    $cargo,
    $size;

    public $successMessage = '';

    public function render()
    {
        return view('livewire.newmember');
    }


    public function submitForm(){

        $this->validate([
            'nombre' =>'required',
            'paterno' => 'required',
            // 'materno'=>'required',
            'foto'=>'required',
            'depto'=>'required',
            'cargo'=>'required',
        ]);

        $member_photo = 'member_'.$this->nombre.'_'.$this->paterno.'_'.$this->foto->getClientOriginalName();

        if(
            $this->foto->storeAs( '/',$member_photo,'teamimages')
            ){

            $memberModel = new Member();
            $registrados = $memberModel::get();
            $this->size = sizeof($registrados);

            Member::create([
                'nombre' =>$this->nombre,
                'paterno' =>$this->paterno,
                'materno'=>$this->materno,
                'foto' =>$member_photo,
                'departamento' => $this->depto,
                'cargo'=>$this->cargo,
                'lugar'=>($this->size+1)
            ]);

        }

        $this->successMessage = 'Integrante Guardado Exitosamente';

        $this->clearForm();

    }

    public function clearForm(){
        $this->nombre = '';
        $this->paterno = '';
        $this->materno = '';
        $this->foto = '';
        $this->cargo = '';
    }
}