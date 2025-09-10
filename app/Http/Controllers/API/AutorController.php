<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function destroy($id)
    {
        $autor = Autor::findOrFail($id);

        if ($autor->libros()->exists()) {
            return response()->json(['error' => 'No se puede eliminar un autor con libros asociados'], 400);
        }

        $autor->delete();

        return response()->json(['message' => 'Autor eliminado correctamente']);
    }
}
