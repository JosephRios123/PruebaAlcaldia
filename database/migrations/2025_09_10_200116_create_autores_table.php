<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('autores', function (Blueprint $table) {
            $table->id('id_autores');
            $table->string('nombre', 20);
            $table->string('apellido', 20);
            $table->date('fecha_nacimiento');
            $table->string('nacionalidad', 20);
            $table->string('biografia', 200);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autores');
    }
};
