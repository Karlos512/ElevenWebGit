<?php

namespace App\Livewire;

use App\Models\Member;
use Livewire\Component;
use Livewire\WithPagination;

class Listmembers extends Component
{
    use WithPagination;
    public $successMessage='',$failMessage='', $tipo='';

    public function render()
    {

        $members = Member::query()
        ->when($this->tipo, function($query){
            $query->where('tipo',$this->tipo);
        })->paginate(10);

        return view('livewire.listmembers')->with(compact('members'));

    }

    public function delete($id){
        $member = Member::findOrFail($id);
        if($member->delete()){
            $this->successMessage = 'Post Eliminado Exitosamente';
        }else{
            $this->failMessage = 'Ocurrio un problema al eliminar';
        }
    }
}