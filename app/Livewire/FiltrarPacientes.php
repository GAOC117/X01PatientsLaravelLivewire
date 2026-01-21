<?php

namespace App\Livewire;

use Livewire\Component;

class FiltrarPacientes extends Component
{


    public $resultado;
    public $nombre;
    public $sexo = "";
    public $correo;
    public $edad;
    public $sintomas;




    public function inputsBusqueda()
    {
        $this->dispatch('filtros', $this->nombre, $this->sexo, $this->correo, $this->edad, $this->sintomas);
    }


    public function limpiarFiltros()
    {
        $this->reset();
        $this->inputsBusqueda();
        $this->dispatch('resetTable');
    }

    public function render()
    {
        return view('livewire.filtrar-pacientes');
    }
}
