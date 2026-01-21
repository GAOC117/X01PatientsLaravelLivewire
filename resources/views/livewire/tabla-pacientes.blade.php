<div>
    <div 
   
    x-data="{ show: false, mensaje: '' }"
    x-on:alerta.window="
        mensaje = $event.detail;
        show = true;
        setTimeout(() => show = false, 3000);
    "
>
    <template x-if="show">
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4" x-text="mensaje"></div>
    </template>
</div>

    <div class="w-full mt-2 ">
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200 text-sm"> <!-- texto más pequeño -->
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Sexo</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Edad</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase tracking-wider">Síntomas</th>
                        <th class="px-3 py-2 text-center font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pacientes as $paciente)
                    <tr>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $paciente->nombre }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $paciente->sexo == 1 ? 'Hombre' : 'Mujer' }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $paciente->correo }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $paciente->edad }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $paciente->sintomas }}</td>
                        <td class="px-3 py-2 whitespace-nowrap flex justify-center gap-2">
                            <button wire:click="editar({{ $paciente->id }})"
                                    class="bg-blue-500 hover:bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">
                                ✎
                            </button>
                            <button wire:click="eliminar({{ $paciente->id }})"
                                    class="bg-red-400 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">
                                🗑
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
    
            <div class="px-3 py-5">
                {{ $pacientes->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    </div>
    

</div>
