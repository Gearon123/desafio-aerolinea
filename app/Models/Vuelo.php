<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Vuelo extends Model
{
    // Definimos los campos que se pueden llenar desde el formulario
    protected $fillable = ['destino', 'fecha_hora_salida', 'avion_id'];

    // Definimos la relación inversa: "Este vuelo pertenece a un avión específico"
    public function avion() {
        return $this->belongsTo(Avion::class);
    }
}