@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>📂 Documentos</h3>
            @if (auth()->user()->rol === 'direccion')
                <a href="{{ route('documentos.create') }}" class="btn btn-success">➕ Nuevo Documento</a>
            @elseif(auth()->user()->rol === 'admin')
                <a href="{{ route('users.index') }}" class="btn btn-info">👥 Usuarios </a>
            @endif

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Buscador --}}
        <div class="mb-3">
            <form action="{{ route('documentos.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="folio" class="form-control" placeholder="Buscar por Folio CEA" value="{{ request('folio') }}">
                <input type="text" name="folioDocumento" class="form-control" placeholder="Buscar por Folio del Documento" value="{{ request('folioDocumento') }}">
                <input type="text" name="departamento" class="form-control" placeholder="Buscar por Departamento Actual" value="{{ request('departamento') }}">
                <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                <a href="{{ route('documentos.index') }}" class="btn btn-secondary">🧹 Limpiar</a>
            </form>
        {{-- Aquí va tu partial de documentos --}}
    @include('documentos.partials.mis_documentos', ['documentos' => $documentos])
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Fecha Turnado</th>
                    <th>Folio CEA</th>
                    <th>Folio del Documento</th>
                    <th>Tipo</th>
                    <th>Remitente</th>
                    <th>Departamento Actual</th>
                    <th>Fecha Límite</th>
                    <th>Días Restantes</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documentos as $doc)
                                    <tr>
                                        <td>
                        @php
                            $primerMovimiento = $doc->movimientos
                                ->sortBy('fecha_turnado')
                                ->first();
                        @endphp

                        @if($primerMovimiento && $primerMovimiento->fecha_turnado)
                            {{ \Carbon\Carbon::parse($primerMovimiento->fecha_turnado)->format('d/m/Y H:i') }}
                        @else
                            -
                        @endif
                    </td>

                                        <td>{{ $doc->folio }}</td>
                                        <td>{{ $doc->folioDocumento }}</td>
                                        <td>{{ $doc->tipo_documento }}</td>
                                        <td>{{ $doc->remitente }}</td>
                                        <td>{{ $doc->departamentoActual->nombre ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($doc->fecha_limite)->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($doc->estado !== 'atendido')
                                                @php
                                                    $dias_restantes = $doc->diasRestantes();
                                                @endphp

                                                @if ($dias_restantes > 5)
                                                    <span class="badge bg-warning text-dark">
                                                        ⏳ Quedan {{ $dias_restantes }} días
                                                    </span>
                                                @elseif ($dias_restantes > 0)
                                                    <span class="badge bg-warning text-dark">
                                                        ⚠️ Quedan {{ $dias_restantes }} días
                                                    </span>
                                                @elseif ($dias_restantes === 0)
                                                    <span class="badge bg-danger">
                                                        🚨 Vence hoy
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        ⛔ Vencido hace {{ abs($dias_restantes) }} días
                                                    </span>
                                                @endif
                                            @endif

                                        </td>
                                        <td>
    @switch($doc->estado)
        @case('pendiente')
            <span class="badge bg-danger">No atendido</span>
            @break

        @case('en_proceso')
            <span class="badge bg-warning text-dark">En proceso</span>
            @break

        @case('atendido')
            <span class="badge bg-success">Atendido</span>
            @break

        @case('cerrado')
            <span class="badge bg-secondary">Cerrado</span>
            @break
    @endswitch
</td>

                                        <td class="d-flex gap-1">
                        <a href="{{ route('documentos.show', $doc->id) }}" 
                            class="btn btn-sm btn-outline-primary">
                            Ver
                        </a>

                        @if(auth()->user()->rol === 'admin')
                            <form action="{{ route('documentos.destroy', $doc->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este documento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    </td>

                                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No hay documentos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Paginación --}}
        {{ $documentos->withQueryString()->links() }}
    </div>
@endsection
