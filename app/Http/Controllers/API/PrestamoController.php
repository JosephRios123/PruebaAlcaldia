<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrestamoRequest;
use App\Http\Resources\PrestamoResource;
use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    // GET /api/prestamos
    public function index(Request $request)
    {
        
        $query = Prestamo::with(['libro', 'usuario']);

        if ($request->filled('usuario_id')) {
            $query->where('id_usuario', $request->query('usuario_id'));
        }

        if ($request->filled('libro_id')) {
            $query->where('id_libro', $request->query('libro_id'));
        }

        if ($request->filled('estado')) {
            $query->where('estado', filter_var($request->query('estado'), FILTER_VALIDATE_BOOLEAN));
        }

        Prestamo::vencidos()->update(['estado' => false]);

        $prestamos = Prestamo::with(['usuario', 'libro'])->get();
        return response()->json($prestamos);

        $perPage = intval($request->query('per_page', 10));
        $prestamos = $query->paginate($perPage);

        return PrestamoResource::collection($prestamos)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    // POST /api/prestamos
    public function store(StorePrestamoRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data) {
            $libro = Libro::lockForUpdate()->find($data['id_libro']); // evita race conditions

            if (! $libro) {
                return response()->json(['message' => 'Libro no encontrado.'], 404);
            }

            if ($libro->stock_disponible <= 0) {
                return response()->json(['message' => 'No hay stock disponible para este libro.'], 400);
            }

            $prestamosActivos = $usuario->prestamos()->where('estado', true)->count();
            if ($prestamosActivos >= 3) {
                return response()->json(['error' => 'El usuario ya tiene 3 préstamos activos'], 400);
            }

            $prestamo = Prestamo::create([
                'id_usuario' => $data['id_usuario'],
                'id_libro' => $data['id_libro'],
                'fecha_prestamo' => $data['fecha_prestamo'] ?? now(),
                'fecha_devolucion_estimada' => $data['fecha_devolucion_estimada'] ?? now()->addDays(15),
                'estado' => true,
            ]);

            $libro->decrement('stock_disponible', 1);

            return (new PrestamoResource($prestamo->load(['libro','usuario'])))
                    ->response()
                    ->setStatusCode(Response::HTTP_CREATED);
        });
    }

    // PUT /api/prestamos/{id}/devolver  -> marcar devuelto
    public function devolver($id)
    {
        return DB::transaction(function () use ($id) {
            $prestamo = Prestamo::with('libro')->find($id);

            if (! $prestamo) {
                return response()->json(['message' => 'Préstamo no encontrado.'], 404);
            }

            if (! $prestamo->estado) {
                return response()->json(['message' => 'El préstamo ya ha sido devuelto.'], 400);
            }

            $prestamo->fecha_devolucion_real = now();
            $prestamo->estado = false;
            $prestamo->save();

            if ($prestamo->libro) {
                $prestamo->libro->increment('stock_disponible', 1);
            }

            return (new PrestamoResource($prestamo->load(['libro','usuario'])))
                    ->response()
                    ->setStatusCode(Response::HTTP_OK);
        });
    }
}
