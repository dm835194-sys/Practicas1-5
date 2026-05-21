<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm">Total de Posts</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $total_posts }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm">Usuarios Registrados</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $total_users }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm">Comentarios Totales</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $total_comments }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">Posts Recientes</h3>
                    <ul class="divide-y divide-gray-200">
                        @foreach($recent_posts as $post)
                            <li class="py-3 flex justify-between">
                                <span class="text-gray-800">{{ Str::limit($post->title, 40) }}</span>
                                <span class="text-sm text-gray-500">{{ $post->author->name ?? 'Sin Autor' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">Registro de Auditoría</h3>
                    <ul class="divide-y divide-gray-200 text-sm text-gray-600">
                        @foreach($recent_audits as $audit)
                            <li class="py-2">
                                <span class="font-bold text-blue-600">{{ $audit->user_name }}</span> 
                                realizó una acción de <span class="uppercase font-bold text-gray-800">{{ $audit->action }}</span> 
                                en <span class="italic">{{ $audit->model_type }} #{{ $audit->model_id }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>