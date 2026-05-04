<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
    
    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-xl p-6">
        
        <!-- Título -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">📚 Lista de Libros</h1>
        </div>

        <!-- Tabla -->         
        <a href="/libros/crear" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-amber-600  mb-10">Registrar nuevo libro</a>
        
        <form action="/libros" method="get">
            <input type="search" name="buscar" class="border p-2" placeholder="buscar...">
            <input type="submit" value="Buscar" class="bg-blue-500 text-white px-4 py-2 rounded-x1 hover:bg-blue-700">
        </form>
        
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                
                <!-- Header -->
                <thead>
                    <tr class="bg-gray-800 text-white text-sm uppercase">
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Título</th>
                        <th class="px-4 py-3 text-left">Cant. Páginas</th>
                        <th class="px-4 py-3 text-left">Gestión</th>
                        <th class="px-4 py-3 text-left">ACCIÓN</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="text-gray-700 text-sm">
                    @foreach($libros as $lib)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-3">{{ $lib->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $lib->titulo }}
                        </td>
                        <td class="px-4 py-3">{{ $lib->cant_pagina }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $lib->gestion }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="/libros/{{ $lib->id }}/editar" class="bg-amber-500 text-white px-4 py-2 rounded-xl hover:bg-amber-700  mb-10">Editar</a>
                            <form action="/libros/{{ $lib->id }}" method="post" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <input type="submit" value="eliminar" class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600  mb-10">
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</div>