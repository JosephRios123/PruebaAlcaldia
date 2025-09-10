<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PrestamoFactory extends Factory
{
    public function definition()
    {
        return [
            'fecha_prestamo' => now(),
            'fecha_devolucion_estimada' => now()->addDays(15),
            'fecha_devolucion_real' => null,
            'estado' => true,
        ];
    }
}
