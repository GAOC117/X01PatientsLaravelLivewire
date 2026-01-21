<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-6  border border-gray-100">
    <h2 class="text-2xl font-bold text-gray-700 mb-5 text-center">Registrar Paciente</h2>

      <div 
   
    x-data="{ show: false, mensaje: '' }"
    x-on:alertaform.window="
        mensaje = $event.detail;
        show = true;
        setTimeout(() => show = false, 3000);
    "
>
    <template x-if="show">
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4" x-text="mensaje"></div>
    </template>
</div>


    <form wire:submit.prevent="submitPaciente" class="space-y-4">

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-medium text-gray-600 mb-1">
                Nombre del paciente
            </label>
            <input id="nombre" type="text" wire:model="nombre"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none bg-gray-50">
            @error('nombre')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <!-- Sexo -->
        <div>
            <label for="sexo" class="block text-sm font-medium text-gray-600 mb-1">
                Sexo del paciente
            </label>
            <select id="sexo" type="text" wire:model="sexo"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none bg-gray-50">
                <option value="" selected disabled> -- Seleccione una opcion --</option>
                <option value=1>Hombre</option>
                <option value=2>Mujer</option>
            </select>
            @error('sexo')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        {{-- correo --}}
        <div>
            <label for="correo" class="block text-sm font-medium text-gray-600 mb-1">
                Correo del paciente
            </label>
            <input id="correo" type="email" wire:model="correo"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none bg-gray-50">
            @error('correo')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Edad -->
        <div>
            <label for="edad" class="block text-sm font-medium text-gray-600 mb-1">
                Edad del paciente
            </label>
            <input id="edad" type="number" wire:model="edad"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none bg-gray-50">
            @error('edad')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Síntomas -->
        <div>
            <label for="sintomas" class="block text-sm font-medium text-gray-600 mb-1">
                Síntomas del paciente
            </label>
            <textarea id="sintomas" wire:model="sintomas" rows="3"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none bg-gray-50"></textarea>
            @error('sintomas')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex justify-center gap-2 mt-6">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2 rounded-lg shadow-md transition">
                {{ $edicion ? 'Editar paciente' : 'Agregar paciente' }}
            </button>

            @if ($edicion)
                <button
                type="button"
                wire:click='cancelarEdicion'
                    class="bg-red-600 hover:bg-red-700 text-white font-bold px-5 py-2 rounded-lg shadow-md transition">
                    Cancelar
                </button>
            @endif


        </div>

    </form>



    {{-- @if ($resultado)
    <p>Paciente creado con ID: {{ $resultado->id }}</p>
@endif --}}
</div>
