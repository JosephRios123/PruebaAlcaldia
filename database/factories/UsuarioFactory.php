<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UsuarioFactory extends Factory
{
    public function definition()
    {
        return [
            'nombre' => substr($this->faker->name, 0, 50),
            'email' => $this->faker->unique()->safeEmail,
            'telefono' => $this->faker->numerify('###########'), 
            'fecha_registro' => now(),
            'estado' => true,
        ];
    }
}
