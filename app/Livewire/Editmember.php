<?php

namespace App\Livewire;

use Livewire\WithFileUploads;
use Livewire\Component;
use App\Models\Member;

class Editmember extends Component
{
    use WithFileUploads;

    public
    $id_member,
    $nombre,
    $paterno,
    $materno,
    $foto,
    $depto,
    $cargo,
    $lugar,
    $size;

    public function mount($id)
    {
        $this->id_member = $id;
        $this->informacion = Member::where('id', $id)->first();

        $this->nombre=$this->informacion->nombre;
        $this->paterno = $this->informacion->paterno;
        $this->materno = $this->informacion->materno;
        $this->foto = $this->informacion->foto;
        $this->cargo = $this->informacion->cargo;
    }

    public function render()
    {
        $memberModel = new Member();
        $registrados = $memberModel::get();
        $this->size = sizeof($registrados);
        return view('livewire.editmember');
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

        if(!(is_string($this->foto))){
            $member_photo = 'member_'.$this->nombre.'_'.$this->paterno.'_'.$this->foto->getClientOriginalName();
            $this->foto->storeAs( '/',$member_photo,'teamimages');
        }else{
            $member_photo = $this->foto;
        }


        $datos=[
            'nombre' =>$this->nombre,
            'paterno' =>$this->paterno,
            'materno'=>$this->materno,
            'foto'=>$member_photo,
            'departamento'=>$this->depto,
            'cargo'=>$this->cargo,
            'lugar'=>$this->lugar
        ];

        $current_member = Member::find($this->id_member);
        if($current_member->update($datos)){
            $this->successMessage = 'Cambios guardados Exitosamente';
            return redirect()->to('/panel/lista-miembros');
        }else{
            $this->successMessage = 'Algo salio mal, intenta de nuevo';
        }

    }

}