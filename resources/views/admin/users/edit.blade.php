<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar usuario
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="bg-white p-6 shadow-sm sm:rounded-lg dark:bg-gray-800">
                @csrf
                @method('PATCH')
                @include('admin.users._form', ['submit' => 'Guardar cambios'])
            </form>
        </div>
    </div>
</x-app-layout>
