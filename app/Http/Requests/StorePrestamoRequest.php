<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrestamoRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'id_usuario' => 'required|integer|exists:usuarios,id_usuarios',
            'id_libro' => 'required|integer|exists:libros,id_libros',
            'fecha_prestamo' => 'nullable|date',
            'fecha_devolucion_estimada' => 'nullable|date|after_or_equal:fecha_prestamo',
        ];
    }
}
