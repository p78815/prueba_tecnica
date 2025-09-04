<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use Illuminate\Http\Request;

class PublicacionController extends Controller
{
    // Otros métodos como index(), create(), etc., irán aquí...

    // ✅ Método AJAX para cambiar estado
    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:publico,privado,borrador',
        ]);

        $publicacion = Publicacion::findOrFail($id);
        $publicacion->estado = $request->estado;
        $publicacion->save();

        return response()->json(['success' => true]);
    }
}
