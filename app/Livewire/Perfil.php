<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class Perfil extends Component
{
    use WithFileUploads;

    public $tituloPagina;
    public $empleado, $user;
    public $password, $password1, $password2, $signature, $signatureKey;

    function mount() : void {
        $this->tituloPagina = "Mi Perfil";
        $this->user = auth()->user();
        $this->empleado = $this->user->empleado;
        $this->signature = "";
    }
    function validationAttributes() : array {
        return [
            'password' => 'contraseña',
            'password1' => 'nueva contraseña',
            'password2' => 'confirma nueva contraseña',
        ];
    }
    function guardarContra() : void {

        if(!empty($this->password)){
            $this->validate([
                'password' => 'required',
                'password1' => 'required|same:password2',
                'password2' => 'required'
            ]);
            if(Hash::check($this->password, $this->user->password)){
                $this->user->password = Hash::make($this->password1);
                $this->user->save();

                $this->password = "";
                $this->password1 = "";
                $this->password2 = "";

                $resp['type'] = 'success';
                $resp['message'] = 'Actualizado con exito';
            }else{
                $resp['type'] = 'error';
                $resp['message'] = 'La contraseña actual es incorrecta';
            }
            $this->dispatch('alert', $resp);
        }
    }
    function guardarFirma() : void {
        
        $this->validate([
            'signature' => 'image|mimes:png|max:2024'
        ]);

        if($this->signature){
            
            DB::beginTransaction();

            try {
                $this->empleado->firma = $this->signature->store('firmas', 'public');
                $this->empleado->save();
                $this->signatureKey = rand();

                $this->signature = "";

                $resp['type'] = 'success';
                $resp['message'] = 'Actualizado con exito';
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                $resp["type"] = 'error';
                $resp["message"] = $e->getMessage();
            }
        }else{
            $resp["type"] = 'error';
            $resp["message"] = 'Debe seleccionar una imagen';
        }
        
        $this->dispatch('alert', $resp);
    }
    public function render()
    {
        return view('livewire.perfil');
    }
}
