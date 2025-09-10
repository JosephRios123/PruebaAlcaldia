<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Libro extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'libros';
    protected $primaryKey = 'id_libros';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'isbn',
        'año_publicacion',
        'numero_paginas',
        'descripcion',
        'stock_disponible',
    ];

    protected $casts = [
        'año_publicacion' => 'date',
    ];

    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'libro_autor', 'id_libro', 'id_autor');
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'id_libro', 'id_libros');
    }

    public function scopeDisponibles($query)
    {
        return $query->where('stock_disponible', '>', 0);
    }

    public function scopePorAnio($query, $anio)
    {
        return $query->whereYear('año_publicacion', $anio);
    }

    public function scopePorAutor($query, $autorId)
    {
        return $query->whereHas('autores', fn($q) => $q->where('id_autores', $autorId));
    }

    public function setTituloAttribute($value)
    {
        $this->attributes['titulo'] = ucfirst($value);
    }
}
