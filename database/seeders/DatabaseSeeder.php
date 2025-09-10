<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Autor;
use App\Models\Libro;
use App\Models\Usuario;
use App\Models\Prestamo;

class DatabaseSeeder extends Seeder
{
    public function run()
    {

        $autores = Autor::factory(10)->create();


        $libros = Libro::factory(20)->create();

        foreach ($libros as $libro) {
            $autoresRandom = $autores->random(rand(1, 2))->pluck('id_autores');
            $libro->autores()->attach($autoresRandom);
        }

        $usuarios = Usuario::factory(15)->create();

        Prestamo::factory(10)->make()->each(function ($prestamo) use ($usuarios, $libros) {
            $prestamo->id_usuario = $usuarios->random()->id_usuarios;
            $prestamo->id_libro = $libros->random()->id_libros;
            $prestamo->save();
        });
    }
}
