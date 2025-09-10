<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LibroResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id_libros,
            'titulo' => $this->titulo,
            'isbn' => $this->isbn,
            'año_publicacion' => $this->año_publicacion ? $this->año_publicacion->toDateString() : null,
            'numero_paginas' => $this->numero_paginas,
            'descripcion' => $this->descripcion,
            'stock_disponible' => $this->stock_disponible,
            'autores' => $this->autores->map(fn($a)=>[
                'id' => $a->id_autores,
                'nombre' => $a->nombre,
                'apellido' => $a->apellido,
            ]),
        ];
    }
}
