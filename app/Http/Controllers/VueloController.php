<?php

namespace App\Http\Controllers;
use App\Models\Vuelo;
use App\Models\Avion;
use App\Http\Requests\VueloRequest;

class VueloController extends Controller
{
    // index: Obtiene los datos de la BD y los manda a la tabla principal
    public function index() {
        // Obtenemos todos los vuelos junto con los datos de su avión (Eager Loading para optimizar consultas)
        $vuelos = Vuelo::with('avion')->get();
        // Retornamos la vista 'index' y le inyectamos la variable $vuelos
        return view('vuelos.index', compact('vuelos'));
    }

    // create: Muestra el formulario vacío para registrar un nuevo vuelo
    public function create() {
        // Necesitamos todos los aviones para llenar el menú desplegable del formulario
        $aviones = Avion::all();
        return view('vuelos.create', compact('aviones'));
    }

    // store: Recibe los datos del formulario (ya validados por VueloRequest) y los guarda en MySQL
    public function store(VueloRequest $request) {
        // Vuelo::create inserta el registro usando solo los datos que pasaron la validación
        Vuelo::create($request->validated());
        // Redirige al usuario de vuelta a la tabla principal
        return redirect()->route('vuelos.index');
    }

    // show: Muestra la pantalla de detalles de un solo vuelo
    public function show(Vuelo $vuelo) {
        return view('vuelos.show', compact('vuelo'));
    }

    // edit: Muestra el formulario lleno con los datos listos para ser modificados
    public function edit(Vuelo $vuelo) {
        $aviones = Avion::all();
        return view('vuelos.edit', compact('vuelo', 'aviones'));
    }

    // update: Guarda en la BD los cambios hechos en la pantalla de edición
    public function update(VueloRequest $request, Vuelo $vuelo) {
        // Se actualiza el vuelo específico con los datos validados
        $vuelo->update($request->validated());
        return redirect()->route('vuelos.index');
    }

    // destroy: Elimina físicamente el registro de la Base de Datos
    public function destroy(Vuelo $vuelo) {
        $vuelo->delete();
        return redirect()->route('vuelos.index');
    }
}