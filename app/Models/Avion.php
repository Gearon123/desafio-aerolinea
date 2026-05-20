<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Avion extends Model
{
    // Le indicamos explícitamente a Laravel cómo se llama la tabla en MySQL
    protected $table = 'aviones'; 
    
    // $fillable protege la base de datos: solo permite insertar datos en estas columnas (Seguridad contra asignación masiva)
    protected $fillable = ['modelo', 'capacidad_pasajeros'];

    // Definimos la relación de 1 a N: "Un avión tiene muchos vuelos"
    public function vuelos() {
        return $this->hasMany(Vuelo::class);
    }
}