<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Departamento;
use App\Models\Movimiento;
use App\Models\Archivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // 📜 Lista los documentos visibles para el usuario actual
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Documento::with([
            'departamentoActual',
            'movimientos',
        ])
            ->withMin('movimientos', 'fecha_turnado');

        if (!in_array($user->rol, ['admin', 'direccion'])) {
            $query->where('departamento_actual_id', $user->departamento_id);
        }

        if ($request->filled('folio')) {
            $query->where('folio', 'like', '%' . $request->folio . '%');
        }

        if ($request->filled('folioDocumento')) {
            $query->where('folioDocumento', 'like', '%' . $request->folioDocumento . '%');
        }

        if ($request->filled('departamento')) {
            $query->whereHas('departamentoActual', function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->departamento . '%');
            });
        }

        $documentos = $query
            ->orderBy('movimientos_min_fecha_turnado', 'desc')
            ->paginate(10);

        $departamentos = Departamento::orderBy('nombre')->get();

        return view('documentos.index', compact('documentos', 'departamentos'));
    }

    public function create()
    {
        $departamentos = Departamento::all();
        return view('documentos.create', compact('departamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'folio' => 'required|string|max:50',
            'folioDocumento' => 'nullable|string',
            'tipo_documento' => 'required|string|max:100',
            'remitente' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'turnado_a' => 'required|exists:departamentos,id',
            'fecha_limite' => 'required|date',
            'archivos.*' => 'file|max:10240',
        ]);

        $user = Auth::user();

        $documento = Documento::create([
            'folio' => $request->folio,
            'folioDocumento' => $request->folioDocumento,
            'fecha' => now(),
            'tipo_documento' => $request->tipo_documento,
            'remitente' => $request->remitente,
            'descripcion' => $request->descripcion,
            'estado' => 'pendiente',
            'departamento_actual_id' => $request->turnado_a,
            'fecha_limite' => $request->fecha_limite,
            'creado_por' => $user->id,
        ]);

        Movimiento::create([
            'documento_id' => $documento->id,
            'de_departamento_id' => $user->departamento_id ?? null,
            'a_departamento_id' => $request->turnado_a,
            'fecha_turnado' => now(),
            'observaciones' => 'Documento creado y turnado.',
        ]);

        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $file) {
                $ruta = $file->store('documentos/' . $documento->id, 'public');

                Archivo::create([
                    'documento_id' => $documento->id,
                    'user_id' => $user->id,
                    'nombre_archivo' => $file->getClientOriginalName(),
                    'ruta' => $ruta,
                ]);
            }
        }

        return redirect()->route('documentos.show', $documento)
            ->with('success', 'Documento creado y archivos adjuntos correctamente.');
    }

    public function show(Documento $documento)
{
    $user = Auth::user();

    if (
        !in_array($user->rol, ['direccion', 'admin']) &&
        $documento->departamento_actual_id !== $user->departamento_id
    ) {
        return redirect()->route('documentos.index')
            ->with('warning', 'No tienes permiso para ver este documento.');
    }

    // Cambiar estado a en_proceso al verlo
    if (
        $user->rol === 'usuario' &&
        $documento->estado === 'pendiente' &&
        $documento->departamento_actual_id === $user->departamento_id
    ) {
        $documento->update(['estado' => 'en_proceso']);
    }

    $documento->load([
        'archivos' => fn ($q) => $q->orderBy('created_at', 'desc'),
        'archivos.usuario',
        'movimientos.aDepartamento',
        'movimientos.deDepartamento',
        'departamentoActual'
    ]);

    $departamentos = Departamento::where(
        'id',
        '!=',
        $documento->departamento_actual_id
    )->get();

    // ✅ DOCUMENTOS QUE HE REASIGNADO
    $documentosReasignados = Documento::whereHas('movimientos', function ($q) use ($user) {
            $q->where('de_departamento_id', $user->departamento_id);
        })
        ->where('id', '!=', $documento->id)
        ->with('departamentoActual')
        ->orderBy('updated_at', 'desc')
        ->get();

    return view('documentos.show', compact(
        'documento',
        'departamentos',
        'documentosReasignados'
    ));
}


    public function turnar(Request $request, Documento $documento)
    {
        $request->validate([
            'a_departamento_id' => 'required|exists:departamentos,id',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        Movimiento::create([
            'documento_id' => $documento->id,
            'de_departamento_id' => $user->departamento_id ?? $documento->departamento_actual_id,
            'a_departamento_id' => $request->a_departamento_id,
            'fecha_turnado' => now(),
            'observaciones' => $request->observaciones,
        ]);

        $documento->update([
            'departamento_actual_id' => $request->departamento_id,
            'estado' => 'pendiente'
        ]);

        return back()->with('success', 'Documento turnado correctamente.');
    }

    public function atender(Documento $documento)
    {
        $user = Auth::user();

        if ($documento->departamento_actual_id !== $user->departamento_id) {
            return redirect()->route('documentos.index')
                ->with('warning', 'No tienes permiso para atender este documento.');
        }

        if ($documento->estado === 'atendido') {
            return redirect()->route('documentos.index')
                ->with('warning', 'Este documento ya fue atendido.');
        }

        $idDG = Departamento::where('nombre', 'LIKE', '%Dirección General%')->value('id');

        $documento->update([
            'estado' => 'atendido',
            'departamento_actual_id' => $idDG,
        ]);

        $mov = $documento->movimientos()->latest()->first();
        if ($mov) {
            $mov->update([
                'atendido_por' => $user->id,
                'fecha_atendido' => now(),
            ]);
        }

        return redirect()->route('documentos.index')
            ->with('success', 'Documento atendido correctamente.');
    }

    public function subirArchivo(Request $request, Documento $documento)
    {
        $request->validate([
            'archivos' => 'required|array',
            'archivos.*' => 'file|max:10240',
        ]);

        foreach ($request->file('archivos') as $file) {
            $ruta = $file->store('documentos/' . $documento->id, 'public');

            $documento->archivos()->create([
                'user_id' => Auth::id(),
                'nombre_archivo' => $file->getClientOriginalName(),
                'ruta' => $ruta,
            ]);
        }

        return back()->with('success', 'Archivos subidos correctamente.');
    }

    public function descargarArchivo(Archivo $archivo)
    {
        $documento = $archivo->documento;

        if (
            !in_array(Auth::user()->rol, ['admin', 'direccion']) &&
            $documento->departamento_actual_id !== auth()->user()->departamento_id
        ) {
            return redirect()->route('documentos.index')
                ->with('warning', 'No tienes permiso para descargar este archivo.');
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($archivo->ruta)) {
            abort(404, 'Archivo no encontrado.');
        }

        $rutaCompleta = $disk->path($archivo->ruta);
        $mimeType = mime_content_type($rutaCompleta);

        if (str_starts_with($mimeType, 'image/') || $mimeType === 'application/pdf') {
            return response()->file($rutaCompleta, [
                'Content-Disposition' => 'inline; filename="' . $archivo->nombre_archivo . '"'
            ]);
        }

        return response()->download($rutaCompleta, $archivo->nombre_archivo);
    }

    public function destroy($id)
    {
        if (auth()->user()->rol !== 'admin') {
            abort(403, 'No autorizado');
        }

        $documento = Documento::findOrFail($id);
        $documento->delete();

        return redirect()->route('documentos.index')
            ->with('success', 'Documento eliminado correctamente');
    }

    public function reasignar(Request $request, Documento $documento)
    {
        $user = auth()->user();

        if ($documento->departamento_actual_id !== $user->departamento_id) {
            return redirect()->back()->with('warning', 'No tienes permiso para reasignar este documento.');
        }

        $request->validate([
            'nuevo_departamento_id' => 'required|exists:departamentos,id',
            'archivos' => 'nullable|array',
            'archivos.*' => 'file|max:10240',
        ]);

        $nuevoDepartamentoId = $request->nuevo_departamento_id;

        // Crear movimiento
        $documento->movimientos()->create([
            'de_departamento_id' => $documento->departamento_actual_id,
            'a_departamento_id' => $nuevoDepartamentoId,
            'fecha_turnado' => now(),
            'observaciones' => $request->observaciones,
        ]);

        // Actualizar departamento actual
        $documento->departamento_actual_id = $nuevoDepartamentoId;
        $documento->estado = 'pendiente';
        $documento->save();

        // Subir archivos si existen
        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $file) {
                $ruta = $file->store('documentos/' . $documento->id, 'public');

                $documento->archivos()->create([
                    'user_id' => $user->id,
                    'nombre_archivo' => $file->getClientOriginalName(),
                    'ruta' => $ruta,
                ]);
            }
        }

        return redirect()->route('documentos.show', $documento->id)
            ->with('success', 'Documento reasignado correctamente.');
    }

    public function misDocumentos()
    {
        $user = auth()->user();
        $documentos = Documento::where('departamento_actual_id', $user->departamento_id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('documentos.partials.mis_documentos', compact('documentos'));
    }

    public function formReasignar(Documento $documento)
    {
        $user = auth()->user();

        if ($documento->departamento_actual_id !== $user->departamento_id) {
            return redirect()->route('documentos.index')
                ->with('warning', 'No tienes permiso para reasignar este documento.');
        }

        $departamentos = Departamento::where(
            'id',
            '!=',
            $documento->departamento_actual_id
        )->get();

        return view('documentos.reasignar', compact('documento', 'departamentos'));
    }

    


}
