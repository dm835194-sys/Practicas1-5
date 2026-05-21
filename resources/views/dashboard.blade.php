<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    
                    <hr class="my-6 border-gray-300">
                    <h3 class="text-lg font-bold mb-4">Crear un Nuevo Post con Archivos</h3>
                    
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        
                        <input type="hidden" name="category_id" value="1">

                        <div>
                            <label class="block font-bold">Título:</label>
                            <input type="text" name="title" class="border rounded w-full p-2" placeholder="Ej: Mi primer post" required>
                        </div>

                        <div>
                            <label class="block font-bold">Contenido (Mínimo 50 letras):</label>
                            <textarea name="content" class="border rounded w-full p-2" rows="3" placeholder="Escribe al menos 50 caracteres aquí para que pase la validación del sistema..." required></textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-blue-600">Subir imágenes o documentos (Máximo 5):</label>
                            <input type="file" name="attachments[]" multiple class="border rounded w-full p-2">
                        </div>

                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Guardar Post y Subir Archivos
                        </button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>