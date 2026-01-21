<?php

namespace App\Livewire;

use App\Models\Paciente;
use Carbon\Traits\ToStringFormat;
use Livewire\Component;

class FormularioPaciente extends Component
{

    public $listeners = ['editar'];

    public $edicion = false;
    public $resultado;
    public $nombre;
    public $sexo = "";
    public $correo;
    public $edad;
    public $sintomas;
    public $pacienteSeleccionado;



    public function cancelarEdicion()
    {
        $this->reset();
        $this->edicion = false;
        $this->resetErrorBag();
    }

    public function editar(Paciente $pacienteSeleccionado)
    {

        $this->pacienteSeleccionado = $pacienteSeleccionado;
        $this->edicion = true;

        $this->nombre = $pacienteSeleccionado->nombre;
        $this->sexo = $pacienteSeleccionado->sexo;
        $this->correo = $pacienteSeleccionado->correo;
        $this->edad = $pacienteSeleccionado->edad;
        $this->sintomas = $pacienteSeleccionado->sintomas;
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'sexo.required' => "Debe seleccionar el sexo del paciente",
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El formato de correo no es correcto',
            'correo.unique' => 'Este correo ya existe en la base de datos',
            'edad.required' => 'La edad es obligatoria.',
            'edad.integer' => 'La edad debe ser numerica',
            'edad.min' => 'La edad minima debe ser de 0 años',
            'sintomas.required' => 'Los sintomas son obligatorios',
            'sintomas.min' => 'Los sintomas deben ser de al menos 3 caracteres.'
        ];
    }


    public function submitPaciente()
    {

        $paciente = $this->validate([
            'nombre' => 'required|min:3',
            'sexo' => 'required',
            'correo' => 'required|email|unique:pacientes,correo,' . ($this->pacienteSeleccionado->id ?? ''),
            'edad' => 'required|integer|min:0',
            'sintomas' => 'required|min:3'
        ]);

        if ($this->edicion) {
            $this->pacienteSeleccionado->update($paciente);
            $this->dispatch('alertaform','Paciente editado correctamente');
         
        } else {




            $this->resultado = Paciente::create($paciente);
            $this->dispatch('alertaform','Paciente agregado correctamente');
            
        }
        $this->reset();
        $this->dispatch('resetTable');
    }

    public function render()
    {

        //  dump('Render llamado: ', $this->edicion, $this->nombre);
        
        return view('livewire.formulario-paciente', [
            "resultado" => $this->resultado
        ]);
    }
}
