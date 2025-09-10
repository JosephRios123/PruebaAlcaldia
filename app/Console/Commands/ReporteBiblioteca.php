<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Usuario;
use DB;

class ReporteBiblioteca extends Command
{
    protected $signature = 'reporte:biblioteca';
    protected $description = 'Genera un reporte de la biblioteca';

    public function handle()
    {
        $this->info("Reporte de la Biblioteca");

        // Libros más prestados
        $librosMasPrestados = Prestamo::select('id_libro', DB::raw('count(*) as total'))
            ->groupBy('id_libro')
            ->orderByDesc('total')
            ->take(5)
            ->with('libro')
            ->get();

        $this->info("\nTop 5 libros más prestados:");
        foreach ($librosMasPrestados as $item) {
            $this->line("{$item->libro->titulo} - {$item->total} préstamos");
        }

        // Usuarios con préstamos vencidos
        $usuariosVencidos = Usuario::whereHas('prestamos', function($q) {
            $q->where('fecha_devolucion_estimada', '<', now())
              ->whereNull('fecha_devolucion_real')
              ->where('estado', true);
        })->get();

        $this->info("\nUsuarios con préstamos vencidos:");
        foreach ($usuariosVencidos as $usuario) {
            $this->line("{$usuario->nombre} ({$usuario->email})");
        }

        // Libros sin stock
        $librosSinStock = Libro::where('stock_disponible', 0)->get();

        $this->info("\nLibros sin stock:");
        foreach ($librosSinStock as $libro) {
            $this->line("{$libro->titulo} (ISBN: {$libro->isbn})");
        }

        return Command::SUCCESS;
    }
}
