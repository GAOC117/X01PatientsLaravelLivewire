<x-app-layout>
    <div class="container mx-auto">

        <h1 class="text-4xl font-bold my-5 pt-5">Pacientes X01</h1>

        <div class="grid grid-cols-6">
            <!-- Formulario: ancho fijo y altura mínima -->
          <div class="col-span-2 place-items-center place-content-center">

            

                <livewire:formulario-paciente/>
            </div>

            <!-- Tabla: ocupa el resto del espacio -->
            <div class="col-span-4">

                <livewire:filtrar-pacientes />
                <livewire:tabla-pacientes />
            </div>
        </div>
        
    </div>
</x-app-layout>
