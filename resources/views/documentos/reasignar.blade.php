@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                🔄 Reasignar Documento
            </div>

            <div class="card-body">
                <p><strong>Folio:</strong> {{ $documento->folio }}</p>
                <p><strong>Departamento actual:</strong>
                    {{ $documento->departamentoActual->nombre }}</p>

                {{-- Archivos actuales --}}
                <hr>
                <h6>📎 Archivos actuales</h6>
                <ul>
                    @foreach($documento->archivos as $archivo)
                        <li>{{ $archivo->nombre_archivo }}</li>
                    @endforeach
                </ul>

                <hr>

                <form action="{{ route('documentos.reasignar', $documento->id) }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Departamento destino</label>
                        <select name="nuevo_departamento_id"
                                class="form-select"
                                required>
                            @foreach($departamentos as $dep)
                                <option value="{{ $dep->id }}">
                                    {{ $dep->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones"
                                    class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Archivos del turno</label>
                        <input type="file"
                                name="archivos[]"
                                class="form-control"
                                multiple>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('documentos.show', $documento->id) }}"
                            class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button class="btn btn-primary">
                            Reasignar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
