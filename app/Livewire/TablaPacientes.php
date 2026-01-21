<?php

namespace App\Livewire;

use App\Models\Paciente;
use Livewire\Component;
use Livewire\WithPagination;

class TablaPacientes extends Component
{

    use WithPagination;

   
    public $nombre;
    public $sexo;
    public $correo;
    public $edad;
    public $sintomas;

    public $pacienteSeleccionado;

    // // Listener si quieres actualizar la tabla cuando se agrega un paciente
    // es "emisor" => "receptor"
    protected $listeners = [
        'resetTable',
        'filtros',
        
    ];

    public function filtros($nombre, $sexo, $correo, $edad, $sintomas)
    {

        $this->nombre = $nombre;
        $this->sexo = $sexo;
        $this->correo = $correo;
        $this->edad = $edad;
        $this->sintomas = $sintomas;
    }

    public function resetTable()
    {
        $this->gotoPage(1); // Reinicia a la primera página
        
    }

   
    public function editar($id)
    {
        $this->pacienteSeleccionado = Paciente::find($id);
        // dd($this->pacienteSeleccionado->nombre);
        $this->dispatch('editar', $this->pacienteSeleccionado);
        // $this->dispatchBrowserEvent('open-modal', ['detail' => 'modalEditar']);
    }

    public function eliminar($id)
    {
        $paciente = Paciente::find($id);
        $paciente->delete();
        $this->resetTable();
        $this->dispatch('alerta', 'Paciente eliminado correctamente');
    
    }

    public function render()
    {

        $pacientes = Paciente::query()
            ->when($this->nombre, function ($query) {
                $query->where('nombre', 'LIKE', "%{$this->nombre}%");
            })
            ->when($this->edad, function ($query) {
                $query->where('edad', $this->edad);
            })
            ->when($this->correo, function ($query) {
                $query->where('correo', 'LIKE', "%{$this->correo}%");
            })
            ->when($this->sintomas, function ($query) {
                $query->where('sintomas', 'LIKE', "%{$this->sintomas}%");
            })
            ->when($this->sexo, function ($query) {
                $query->where('sexo', $this->sexo);
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('livewire.tabla-pacientes', [
            'pacientes' => $pacientes
        ]);
    }
}
