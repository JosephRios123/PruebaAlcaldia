<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLibroRequest;
use App\Http\Requests\UpdateLibroRequest;
use App\Http\Resources\LibroResource;
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LibroController extends Controller
{
    // GET /api/libros
    public function index(Request $request)
    {
        $query = Libro::query()->with('autores');

        if ($request->filled('titulo')) {
            $query->where('titulo', 'ilike', '%'.$request->query('titulo').'%');
        }

        if ($request->filled('anio')) {
            $query->whereYear('año_publicacion', $request->query('anio'));
        }

        if ($request->filled('autor_id')) {
            $query->porAutor($request->query('autor_id'));
        }

        if ($request->boolean('disponible')) {
            $query->disponibles();
        }

        
        $perPage = intval($request->query('per_page', 10));
        $libros = $query->paginate($perPage);

        return LibroResource::collection($libros)
                ->response()
                ->setStatusCode(Response::HTTP_OK);
    }

    // GET /api/libros/{id}
    public function show($id)
    {
        $libro = Libro::with('autores')->find($id);

        if (! $libro) {
            return response()->json(['message' => 'Libro no encontrado.'], 404);
        }

        return (new LibroResource($libro))->response()->setStatusCode(Response::HTTP_OK);
    }

    // POST /api/libros
    public function store(StoreLibroRequest $request)
    {
        $data = $request->validated();
        $autores = $data['autores'] ?? [];

        $libro = Libro::create(collect($data)->except('autores')->toArray());

        if (!empty($autores)) {
            $libro->autores()->attach($autores);
        }

        return (new LibroResource($libro->load('autores')))
                    ->response()
                    ->setStatusCode(Response::HTTP_CREATED);
    }

    // PUT /api/libros/{id}
    public function update(UpdateLibroRequest $request, $id)
    {
        $libro = Libro::find($id);
        if (! $libro) {
            return response()->json(['message' => 'Libro no encontrado.'], 404);
        }

        $data = $request->validated();
        $autores = $data['autores'] ?? null;

        $libro->update(collect($data)->except('autores')->toArray());

        if (is_array($autores)) {
            $libro->autores()->sync($autores);
        }

        return (new LibroResource($libro->load('autores')))
                    ->response()
                    ->setStatusCode(Response::HTTP_OK);
    }

    // DELETE /api/libros/{id}  (soft delete)
    public function destroy($id)
    {
        $libro = Libro::find($id);
        if (! $libro) {
            return response()->json(['message' => 'Libro no encontrado.'], 404);
        }

        $libro->delete();

        return response()->json(['message' => 'Libro eliminado (soft delete).'], 200);
    }
}
