<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrestamoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id_prestamos,
            'usuario' => [
                'id' => $this->usuario->id_usuarios ?? null,
                'nombre' => $this->usuario->nombre ?? null,
            ],
            'libro' => [
                'id' => $this->libro->id_libros ?? null,
                'titulo' => $this->libro->titulo ?? null,
            ],
            'fecha_prestamo' => $this->fecha_prestamo?->toDateString(),
            'fecha_devolucion_estimada' => $this->fecha_devolucion_estimada?->toDateString(),
            'fecha_devolucion_real' => $this->fecha_devolucion_real?->toDateString(),
            'estado' => (bool) $this->estado,
        ];
    }
}
