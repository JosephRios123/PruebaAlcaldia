<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AutorFactory extends Factory
{
    public function definition()
    {
        return [
            'nombre' => substr($this->faker->firstName, 0, 20),
            'apellido' => substr($this->faker->lastName, 0, 20),
            'fecha_nacimiento' => $this->faker->date(),
            'nacionalidad' => substr($this->faker->country, 0, 20),
            'biografia' => substr($this->faker->text(180), 0, 200),
        ];
    }
}
