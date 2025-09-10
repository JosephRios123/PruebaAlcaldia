<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id('id_libros');
            $table->string('titulo', 100);
            $table->string('isbn', 20)->unique();
            $table->date('año_publicacion');
            $table->integer('numero_paginas');
            $table->string('descripcion', 500)->nullable();
            $table->integer('stock_disponible');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
