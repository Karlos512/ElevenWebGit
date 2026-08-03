<?php

namespace App\Livewire;

use Livewire\Component;
use App\Mail\ContactMail;
use App\Models\ContactEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class Formcontact extends Component
{
    public $remitente,$email, $data,$successMessage, $response;

    public function render()
    {
        return view('livewire.formcontact');
    }

    public function sendform(Request $request){

        $this->validate([
            'remitente' =>'required',
            // 'email' => 'required|email',
            'email' => 'required|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
        ]);

        $this->data['remitente'] = $this->remitente;
        $this->data['correo'] = $this->email;

        $this->response = $this->send_email_contacto($this->data);
        if($this->response == 200){

            $ips = $request->ips();
            if (!empty($ips)) {
                $ipcliente = end($ips);
            }

            ContactEmails::create([
                'cliente' =>$this->remitente,
                'email' =>$this->email,
                'ip'=> $ipcliente,
            ]);

            $this->successMessage = 'Email enviado, Pronto te contactaremos';
            $this->clearForm();
        }else{
            $this->successMessage = 'Algo salio mal, intenta de nuevo';
        }

    }

    public function clearForm(){
        $this->remitente = '';
        $this->email = '';
    }

    public function send_email_contacto($data){

        Mail::to('eleven@eleven.mx')
            // ->send(new ContactMail($request->all()));
            ->send(new ContactMail($data));
            return 200;
    }
}