<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLibroRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'titulo' => 'required|string|max:100',
            'isbn' => 'required|string|max:20|unique:libros,isbn',
            'año_publicacion' => 'required|date',
            'numero_paginas' => 'required|integer|min:1',
            'descripcion' => 'nullable|string|max:500',
            'stock_disponible' => 'required|integer|min:0',

            'autores' => 'nullable|array',
            'autores.*' => 'integer|exists:autores,id_autores',
        ];
    }

    public function messages()
    {
        return [
            'autores.*.exists' => 'El autor indicado no existe.',
        ];
    }
}
