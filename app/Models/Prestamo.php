<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamos';
    protected $primaryKey = 'id_prestamos';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_libro',
        'fecha_prestamo',
        'fecha_devolucion_estimada',
        'fecha_devolucion_real',
        'estado',
    ];

    protected $casts = [
        'fecha_prestamo' => 'date',
        'fecha_devolucion_estimada' => 'date',
        'fecha_devolucion_real' => 'date',
        'estado' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuarios');
    }

    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro', 'id_libros');
    }

    public function scopeVencidos($query)
    {
        return $query->where('fecha_devolucion_estimada', '<', now())
                    ->whereNull('fecha_devolucion_real')
                    ->where('estado', true);
    }
}
