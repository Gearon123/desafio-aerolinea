<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
// Importamos la clase Rule para poder usar validaciones avanzadas en arreglos
use Illuminate\Validation\Rule; 

class VueloRequest extends FormRequest
{
    /**
     * Determine si el usuario está autorizado para hacer esta petición.
     * En este caso, retornamos 'true' porque es un sistema abierto sin roles complejos aún.
     */
    public function authorize(): bool {
        return true; 
    }

    /**
     * Aquí definimos las "Reglas de Negocio". 
     * Si los datos del formulario no cumplen esto, Laravel bloquea la petición automáticamente.
     */
    public function rules(): array {
        return [
            // Destino: Obligatorio, debe ser texto, y SOLO puede ser uno de los elementos de nuestra lista estricta.
            // Esto evita inyecciones de código o destinos inventados alterando el HTML.
            'destino' => ['required', 'string', Rule::in([
                'Madrid, España',
                'Los Ángeles, USA',
                'Miami, USA',
                'Ciudad de México, México',
                'San José, Costa Rica',
                'Bogotá, Colombia',
                'Ciudad de Panamá, Panamá',
                'Ciudad de Guatemala, Guatemala'
            ])],
            
            // Fecha: Obligatoria, formato de fecha válido, y debe ser estrictamente posterior a hoy (after:today)
            'fecha_hora_salida' => ['required', 'date', 'after:today'],
            
            // Avión: Obligatorio, y el ID enviado debe existir en la columna 'id' de la tabla 'aviones'
            'avion_id' => ['required', 'exists:aviones,id'],
        ];
    }

    /**
     * Personalizamos los mensajes de error en español para mejorar la experiencia del usuario (UX)
     */
    public function messages(): array {
        return [
            'destino.required' => 'Debe seleccionar un destino de la lista oficial.',
            'destino.in' => 'El destino seleccionado ha sido alterado y no es una ruta oficial válida.',
            'fecha_hora_salida.required' => 'Debe establecer una fecha y hora para el despegue.',
            'fecha_hora_salida.after' => 'No puedes programar un vuelo en una fecha u hora que ya pasó.',
            'avion_id.required' => 'Es obligatorio asignar una aeronave al vuelo.',
            'avion_id.exists' => 'El avión seleccionado no existe en nuestra base de datos.',
        ];
    }
}