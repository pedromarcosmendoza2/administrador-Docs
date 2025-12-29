@extends('layouts.app')

@section('content')
                <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light"><strong>📘 Detalle del Documento</strong></div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-6"><strong>Folio CEA:</strong> {{ $documento->folio }}</div>
                        <div class="col-md-6"><strong>Folio del Documento:</strong> {{ $documento->folioDocumento }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-6"><strong>Tipo:</strong> {{ $documento->tipo_documento }}</div>
                        <div class="col-md-6"><strong>Remitente:</strong> {{ $documento->remitente }}</div>
                    </div>

                    <div class="row mb-2">
            <div class="col-md-6">
        <strong>Fecha:</strong>
        @php
            $primerMovimiento = $documento->movimientos->sortBy('fecha_turnado')->first();
        @endphp

        @if($primerMovimiento && $primerMovimiento->fecha_turnado)
            {{ \Carbon\Carbon::parse($primerMovimiento->fecha_turnado)->format('d/m/Y H:i') }}
        @else
            -
        @endif
    </div>

            <div class="col-md-6">
        <strong>Fecha límite:</strong>
        {{ \Carbon\Carbon::parse($documento->fecha_limite)->format('d/m/Y') }}

        @if ($documento->estado !== 'atendido')
            @php $dias_restantes = $documento->diasRestantes(); @endphp
            <span class="ms-2">
                @if ($dias_restantes > 5)
                    <span class="badge bg-success fs-5 px-3 py-2">
                        ⏳ Quedan {{ $dias_restantes }} días
                    </span>
                @elseif ($dias_restantes > 0)
                    <span class="badge bg-warning text-dark fs-5 px-3 py-2">
                        ⚠️ Quedan {{ $dias_restantes }} días
                    </span>
                @elseif ($dias_restantes == 0)
                    <span class="badge bg-danger fs-5 px-3 py-2">
                        🚨 Vence hoy
                    </span>
                @else
                    <span class="badge bg-dark fs-5 px-3 py-2">
                        ⛔ Vencido hace {{ abs($dias_restantes) }} días
                    </span>
                @endif
            </span>
        @endif
    </div>

        </div>


                    <div class="mb-2"><strong>Descripción:</strong> {{ $documento->descripcion ?? 'Sin descripción' }}</div>

                    <div class="row mb-2">
                        <div class="col-md-6"><strong>Departamento Actual:</strong> {{ $documento->departamentoActual->nombre ?? 'N/A' }}</div>
                        <div class="col-md-6">
                            <strong>Estado:</strong>
                            <span class="badge 
                                @if($documento->estado === 'pendiente') bg-warning
                                @elseif($documento->estado === 'en_proceso') bg-info
                                @elseif($documento->estado === 'atendido') bg-success
                                @else bg-secondary @endif">
                                {{ ucfirst($documento->estado) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>



                    {{-- Archivos Adjuntos --}}
                    {{-- Archivos Adjuntos --}}
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light">
                        <strong>📎 Archivos Adjuntos</strong>
                    </div>
                    <div class="card-body">

                        @php
                            $archivosEnviados = $documento->archivos->where('user_id', auth()->id());
                            $archivosRecibidos = $documento->archivos->where('user_id', '!=', auth()->id());
                        @endphp

                        <div class="row">

                            {{-- 📥 ARCHIVOS RECIBIDOS --}}
                            <div class="col-md-6">
                                <h6 class="mb-3 text-primary">📥 Archivos Recibidos</h6>

                                @if($archivosRecibidos->count())
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Archivo</th>
                                                <th>Usuario</th>
                                                <th>Tipo</th>
                                                <th>Fecha de Envío</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($archivosRecibidos as $archivo)
                                                @include('documentos.partials.fila-archivo', ['archivo' => $archivo])
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <div class="text-muted">No hay archivos recibidos.</div>
                                @endif
                            </div>

                            {{-- 📤 ARCHIVOS ENVIADOS --}}
                            <div class="col-md-6">
                                <h6 class="mb-3 text-success">📤 Archivos Enviados</h6>

                                @if($archivosEnviados->count())
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Archivo</th>
                                                <th>Usuario</th>
                                                <th>Tipo</th>
                                                <th>Fecha de Envío</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($archivosEnviados as $archivo)
                                                @include('documentos.partials.fila-archivo', ['archivo' => $archivo])
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <div class="text-muted">No has enviado archivos.</div>
                                @endif
                            </div>

                        </div>

                        {{-- Formulario para subir archivos --}}
                        @if(!in_array(auth()->user()->rol, ['admin', 'direccion']))
                            <form action="{{ route('documentos.archivo.store', $documento) }}" method="POST"
                                enctype="multipart/form-data" class="mt-4">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Agregar Archivos</label>
                                    <input type="file" id="archivos-multiples" name="archivos[]" class="form-control" multiple>
                                </div>

                                <ul id="preview-multiples" class="list-group mb-3"></ul>

                                <button type="submit" class="btn btn-primary">Subir Archivos</button>
                            </form>
                        @endif
                    </div>
                </div>


                    {{-- Turnar o marcar como atendido --}}
                    @if (auth()->user()->rol === 'direccion')
                    @elseif ($documento->departamento_actual_id === auth()->user()->departamento_id && $documento->estado !== 'atendido')
                                            <div class="card mb-4">
                                                <div class="card-header bg-light"><strong>✅ Marcar como Atendido</strong></div>
                                                <div class="card-body">
                                                    <form action="{{ route('documentos.atender', $documento->id) }}" method="POST">
                                                        @csrf
                                                        <button class="btn btn-success">Marcar como Atendido</button>
                                                        <a href="{{ route('documentos.reasignar.form', $documento->id) }}"
                           class="btn btn-outline-primary">
                            🔄 Reasignar documento
                        </a>

                                                    </form>
                                                </div>
                                            </div>
                    @endif

                    {{-- Historial de movimientos --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light"><strong>🕓 Historial de Movimientos</strong></div>
                        <div class="card-body p-0">
                            @if ($documento->movimientos->count())
                                                            <table class="table table-sm table-striped mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>De</th>
                                                                        <th>A</th>
                                                                        <th>Fecha Turnado</th>
                                                                        <th>Fecha Atendido</th>
                                                                        <th>Observaciones</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                @foreach ($documento->movimientos as $mov)
                                    <tr>
                                        <td>{{ $mov->deDepartamento->nombre ?? 'Direccion General' }}</td>
                                        <td>{{ $mov->aDepartamento->nombre ?? '-' }}</td>

                                        <td>
                                            @if(!empty($mov->fecha_turnado))
                                                {{ \Carbon\Carbon::parse($mov->fecha_turnado)->format('d/m/Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            @if(!empty($mov->fecha_atendido))
                                                {{ \Carbon\Carbon::parse($mov->fecha_atendido)->format('d/m/Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>{{ $mov->observaciones ?? '-' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>

                                                            </table>
                            @else
                                <div class="p-3 text-center text-muted">No hay movimientos registrados.</div>
                            @endif
                        </div>
                    </div>
                    @if($documentosReasignados->count())
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-light">
                                <strong>📤 Documentos que he reasignado</strong>
                            </div>

                            <div class="card-body p-0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Folio</th>
                                            <th>Documento</th>
                                            <th>Departamento Actual</th>
                                            <th>Estado</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documentosReasignados as $doc)
                                            <tr>
                                                <td>{{ $doc->folio }}</td>
                                                <td>{{ $doc->folioDocumento }}</td>
                                                <td>{{ $doc->departamentoActual->nombre ?? '-' }}</td>
                                                <td>
                                                    <span class="badge 
                                                        @if($doc->estado === 'pendiente') bg-danger
                                                        @elseif($doc->estado === 'en_proceso') bg-warning text-dark
                                                        @elseif($doc->estado === 'atendido') bg-success
                                                        @else bg-secondary @endif">
                                                        {{ ucfirst($doc->estado) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('documentos.show', $doc->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="text-end">
                        <a href="{{ route('documentos.index') }}" class="btn btn-secondary">⬅ Volver al listado</a>
                    </div>
                </div>

@endsection

@section('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('archivos-multiples');
        const preview = document.getElementById('preview-multiples');
        let dataTransfer = new DataTransfer();

        input.addEventListener('change', function () {
            preview.innerHTML = ''; // limpiar preview
            dataTransfer = new DataTransfer(); // reiniciar dataTransfer

            for (let file of input.files) {
                dataTransfer.items.add(file);

                const li = document.createElement('li');
                li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');

                li.innerHTML = `
                    <span>${file.name}</span>
                    <button type="button" class="btn btn-danger btn-sm">Eliminar</button>
                `;

                li.querySelector('button').addEventListener('click', () => {
                    const index = [...dataTransfer.files].indexOf(file);
                    dataTransfer.items.remove(index);
                    li.remove();
                    input.files = dataTransfer.files;
                });

                preview.appendChild(li);
            }

            input.files = dataTransfer.files;
        });
    });
    </script>
@endsection
