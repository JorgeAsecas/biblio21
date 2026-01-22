<x-app-layout>

    <form method="POST" action="{{ empty($idea) ? route('ideas.create') : route('ideas.update', $idea )}}">
        @csrf

        @if(empty($idea))

        @method('post')

        @else

        @method('put')
        @endif
        <!-- Name -->
        <div>
            <x-input-label for="titulo" :value="__('Titulo')" />
            <x-text-input id="titulo" class="block mt-1 w-full" type="text" name="titulo" :value="old('titulo', empty($idea) ?  'Crear' : $idea->titulo)" required />
            <x-input-error :messages="$errors->get('titulo')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="descripcion" :value="__('Descripcion')" />
            <x-text-input id="descripcion" class="block mt-1 w-full" type="text" name="descripcion" :value="old('descripcion', empty($idea) ?  'Introduce descripcion' : $idea->descripcion)" required  />
            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
        </div>



        <div class="flex items-center justify-end mt-4">


            <x-primary-button class="ms-4">
                {{ __('Save') }}
            </x-primary-button>
        </div>
    </form>
</x-app-layout>
