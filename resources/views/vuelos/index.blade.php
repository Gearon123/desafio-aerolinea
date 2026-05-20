@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Vuelos Programados</h1>
    <a href="{{ route('vuelos.create') }}" class="bg-blue-700 text-white px-6 py-3 rounded-lg text-sm hover:bg-blue-800 transition font-bold shadow-md">
        ✈️ Programar Nuevo Vuelo
    </a>
</div>

<div class="bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-100 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-600">
            <tr>
                <th class="p-5 font-bold">Destino</th>
                <th class="p-5 font-bold">Fecha y Hora de Salida</th>
                <th class="p-5 font-bold">Avión Asignado</th>
                <th class="p-5 font-bold text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            
            @foreach($vuelos as $vuelo)
            <tr class="hover:bg-gray-50 transition">
                <td class="p-5 text-gray-800 font-medium">{{ $vuelo->destino }}</td>
                <td class="p-5 text-gray-600">{{ $vuelo->fecha_hora_salida }}</td>
                
                <td class="p-5 text-gray-600">
                    {{ $vuelo->avion ? $vuelo->avion->modelo : 'Sin asignar' }}
                </td>
                
                <td class="p-5 text-right flex justify-end items-center gap-4">
                    <a href="{{ route('vuelos.show', $vuelo) }}" class="text-blue-600 hover:text-blue-800 font-bold text-sm transition">Ver</a>
                    <a href="{{ route('vuelos.edit', $vuelo) }}" class="text-gray-500 hover:text-gray-700 font-bold text-sm transition">Editar</a>
                    
                    <form action="{{ route('vuelos.destroy', $vuelo) }}" method="POST" onsubmit="return confirm('¿Estás seguro de cancelar este vuelo?');" class="inline-block">
                        @csrf 
                        @method('DELETE') <button class="text-red-500 hover:text-red-700 text-sm font-bold transition">Cancelar Vuelo</button>
                    </form>
                </td>
            </tr>
            @endforeach
            
        </tbody>
    </table>

    @if($vuelos->isEmpty())
        <div class="p-10 text-center text-gray-500 font-medium">
            No hay vuelos programados en este momento.
        </div>
    @endif
</div>
@endsection