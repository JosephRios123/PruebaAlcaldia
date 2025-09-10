<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LibroFactory extends Factory
{
    public function definition()
    {
        return [
            'titulo' => substr($this->faker->sentence(3), 0, 100),
            'isbn' => substr($this->faker->unique()->isbn13(), 0, 20),
            'año_publicacion' => $this->faker->date(),
            'numero_paginas' => $this->faker->numberBetween(50, 500),
            'descripcion' => substr($this->faker->text(400), 0, 500),
            'stock_disponible' => $this->faker->numberBetween(0, 20),
        ];
    }
}
