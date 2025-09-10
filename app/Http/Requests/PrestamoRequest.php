<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permitir por ahora
    }

    public function rules(): array
    {
        return [
            'id_usuario' => 'required|exists:usuarios,id_usuarios',
            'id_libro' => 'required|exists:libros,id_libros',
        ];
    }
}
