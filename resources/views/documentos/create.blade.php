@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Crear Nuevo Documento</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('documentos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="folio" class="form-label">Folio CEA</label>
                        <input type="text" name="folio" id="folio" class="form-control" placeholder="FOLIO ASIGNADO POR LA OFICIALÍA DE PARTES DE LA CEABIEN" value="{{ old('folio') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="folioDocumento" class="form-label">Folio del Documento</label>
                        <input type="text" name="folioDocumento" id="folioDocumento" class="form-control" placeholder="FOLIO O NÚMERO DE LA EMISIÓN DEL DOCUMENTO POR EL REMITENTE" value="{{ old('folioDocumento') }}"required>
                    </div>

                    <div class="mb-3">
                        <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                        <input type="text" name="tipo_documento" id="tipo_documento" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="remitente" class="form-label">Remitente</label>
                        <input type="text" name="remitente" id="remitente" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
        <label for="turnado_a" class="form-label">Turnar a</label>
        <select name="turnado_a" id="turnado_a" class="form-select" required>
            @foreach($departamentos as $departamento)
                @if(strtolower($departamento->nombre) !== 'dirección general')
                    <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                @endif
            @endforeach
        </select>
        <div class="mb-3">
        <label for="fecha_limite" class="form-label">Fecha límite de respuesta</label>
        <input type="text" id="fecha_limite" name="fecha_limite" class="form-control" placeholder="Selecciona la fecha límite" value="{{ old('fecha_limite') }}" required>
        </div>
    </div>


                    <div class="mb-3">
                        <label for="archivos" class="form-label">Archivos Adjuntos</label>
                        <input type="file" id="archivos" name="archivos[]" class="form-control" multiple>
                    </div>

                    <ul id="previsualizacion" class="list-group mb-3"></ul>

                    <button type="submit" class="btn btn-success">Crear Documento</button>
                    <a href="{{ route('documentos.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inicializar Flatpickr
        flatpickr("#fecha_limite", {
            altInput: true,           // Muestra fecha en formato bonito
            altFormat: "d/m/Y",       // Formato visible
            dateFormat: "Y-m-d",      // Formato que se envía al servidor
            minDate: "today"          // No permite fechas pasadas
        });

        // Código de previsualización de archivos (tu existente)
        const input = document.getElementById('archivos');
        const preview = document.getElementById('previsualizacion');
        let filesArray = [];

        input.addEventListener('change', function () {
            for (let i = 0; i < input.files.length; i++) {
                const file = input.files[i];
                filesArray.push(file);

                const li = document.createElement('li');
                li.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');

                const span = document.createElement('span');
                span.textContent = file.name;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.classList.add('btn', 'btn-danger', 'btn-sm');
                btn.textContent = 'Eliminar';

                btn.addEventListener('click', function () {
                    filesArray = filesArray.filter(f => f !== file);
                    li.remove();

                    const dataTransfer = new DataTransfer();
                    filesArray.forEach(f => dataTransfer.items.add(f));
                    input.files = dataTransfer.files;
                });

                li.appendChild(span);
                li.appendChild(btn);
                preview.appendChild(li);
            }
        });
    });
    </script>

@endsection