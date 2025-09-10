<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LibroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permitir por ahora
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:100',
            'isbn' => 'required|string|max:20|unique:libros,isbn,' . $this->route('id'),
            'año_publicacion' => 'required|date',
            'numero_paginas' => 'required|integer|min:1',
            'descripcion' => 'nullable|string|max:500',
            'stock_disponible' => 'required|integer|min:0',
            'autores' => 'array', // IDs de autores
            'autores.*' => 'exists:autores,id_autores',
        ];
    }
}
