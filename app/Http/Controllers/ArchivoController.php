<?php

namespace App\Http\Controllers;

use App\Models\Archivo;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ArchivoController extends Controller
{
    public function store(Request $request, Documento $documento)
    {
        // Validación correcta para múltiples archivos
        $request->validate([
            'archivos' => 'required|array',         // el input debe existir
            'archivos.*' => 'file|max:10240',       // cada archivo max 10MB
        ]);

        foreach ($request->file('archivos') as $file) {
            $path = $file->store('documentos/' . $documento->id, 'public');

            Archivo::create([
                'documento_id' => $documento->id,
                'user_id' => Auth::id(),
                'nombre_archivo' => $file->getClientOriginalName(),
                'ruta' => $path,
            ]);
        }

        return back()->with('success', 'Archivos subidos correctamente.');
    }
    public function descargar(Archivo $archivo)
    {
        // Verifica que el archivo exista en el disco
        if (!Storage::disk('public')->exists($archivo->ruta)) {
            abort(404, 'Archivo no encontrado.');
        }

        // Devuelve el archivo para descargar
        return Storage::disk('public')->download($archivo->ruta, $archivo->nombre_archivo);
    }
}
