<!-- resources/views/livewire/filtros-pacientes.blade.php -->
<div class="p-1 bg-gray-100 rounded-lg space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

        <!-- Nombre -->
        <input type="text" wire:model.live="nombre" placeholder="Nombre" class="border rounded-lg px-3 py-2 w-full"
            wire:keyup='inputsBusqueda'>

        <!-- Sexo -->
        <select wire:model.live="sexo" class="border rounded-lg px-3 py-2 w-full" wire:change='inputsBusqueda'>
            <option value="">Todos</option>
            <option value=1>Hombre</option>
            <option value=2>Mujer</option>
        </select>

        <!-- Correo -->
        <input type="text" wire:model.live="correo" placeholder="Correo" class="border rounded-lg px-3 py-2 w-full"
            wire:keyup='inputsBusqueda'>

        <!-- Edad -->
        <input type="number" wire:model.live="edad" placeholder="Edad" class="border rounded-lg px-3 py-2 w-full"
            wire:keyup='inputsBusqueda'>

        <!-- Síntomas -->
        <input type="text" wire:model.live="sintomas" placeholder="Síntomas"
            class="border rounded-lg px-3 py-2 w-full col-span-2" wire:keyup='inputsBusqueda'>
    </div>

    <!-- Botón limpiar -->
    <button wire:click="limpiarFiltros" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
        Limpiar filtros
    </button>
</div>
