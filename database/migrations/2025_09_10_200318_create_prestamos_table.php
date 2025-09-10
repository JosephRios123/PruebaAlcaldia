<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id('id_prestamos');

            $table->foreignId('id_usuario')
                  ->constrained('usuarios', 'id_usuarios')
                  ->onDelete('cascade');

            $table->foreignId('id_libro')
                  ->constrained('libros', 'id_libros')
                  ->onDelete('cascade');

            $table->date('fecha_prestamo')->default(now());
            $table->date('fecha_devolucion_estimada');
            $table->date('fecha_devolucion_real')->nullable();
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
