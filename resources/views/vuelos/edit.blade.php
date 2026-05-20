@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('vuelos.index') }}" class="text-blue-700 hover:underline text-sm font-medium">← Volver al listado</a>
</div>

<h1 class="text-3xl font-bold text-gray-800 mb-6">Modificar Vuelo Internacional</h1>

<form action="{{ route('vuelos.update', $vuelo) }}" method="POST" class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 max-w-2xl">
    
    @csrf
    @method('PUT')
    
    <div class="mb-6">
        <label class="block text-sm font-bold text-gray-700 mb-2">Destino del Vuelo (Rutas Oficiales)</label>
        
        <select name="destino" class="w-full rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 @error('destino') border-red-500 bg-red-50 @else border-gray-300 bg-gray-50 @enderror">
            @php
                $destinos = [
                    'Madrid, España',
                    'Los Ángeles, USA',
                    'Miami, USA',
                    'Ciudad de México, México',
                    'San José, Costa Rica',
                    'Bogotá, Colombia',
                    'Ciudad de Panamá, Panamá',
                    'Ciudad de Guatemala, Guatemala'
                ];
            @endphp
            
            @foreach($destinos as $dest)
                <option value="{{ $dest }}" {{ old('destino', $vuelo->destino) == $dest ? 'selected' : '' }}>
                    ✈️ {{ $dest }}
                </option>
            @endforeach
        </select>
        
        @error('destino')
            <p class="text-red-500 text-sm font-semibold mt-2">⚠️ {{ $message }}</p>
        @enderror
    </div>
    
    <div class="mb-6">
        <label class="block text-sm font-bold text-gray-700 mb-2">Fecha y Hora de Salida</label>
        <input type="datetime-local" name="fecha_hora_salida" value="{{ old('fecha_hora_salida', $vuelo->fecha_hora_salida) }}" 
            min="{{ date('Y-m-d\TH:i') }}"
            class="w-full rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 @error('fecha_hora_salida') border-red-500 bg-red-50 @else border-gray-300 bg-gray-50 @enderror">
        
        @error('fecha_hora_salida')
            <p class="text-red-500 text-sm font-semibold mt-2">⚠️ {{ $message }}</p>
        @enderror
    </div>

    <div class="mb-8">
        <label class="block text-sm font-bold text-gray-700 mb-2">Asignar Avión de la Flota</label>
        <select name="avion_id" class="w-full rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 @error('avion_id') border-red-500 bg-red-50 @else border-gray-300 bg-gray-50 @enderror">
            @foreach($aviones as $avion)
                <option value="{{ $avion->id }}" {{ old('avion_id', $vuelo->avion_id) == $avion->id ? 'selected' : '' }}>
                    {{ $avion->modelo }} (Capacidad: {{ $avion->capacidad_pasajeros }} pax)
                </option>
            @endforeach
        </select>
        
        @error('avion_id')
            <p class="text-red-500 text-sm font-semibold mt-2">⚠️ {{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full bg-blue-700 text-white font-bold text-lg px-5 py-4 rounded-lg hover:bg-blue-800 transition shadow-md">
        🔄 Actualizar Vuelo
    </button>
</form>
@endsection