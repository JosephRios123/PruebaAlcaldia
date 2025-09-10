<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLibroRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $libroId = $this->route('id');

        return [
            'titulo' => 'sometimes|required|string|max:100',
            'isbn' => [
                'sometimes','required','string','max:20',
                Rule::unique('libros','isbn')->ignore($libroId, 'id_libros'),
            ],
            'año_publicacion' => 'sometimes|required|date',
            'numero_paginas' => 'sometimes|required|integer|min:1',
            'descripcion' => 'nullable|string|max:500',
            'stock_disponible' => 'sometimes|required|integer|min:0',
            'autores' => 'nullable|array',
            'autores.*' => 'integer|exists:autores,id_autores',
        ];
    }
}
