@php
    $extension = strtolower(pathinfo($archivo->nombre_archivo, PATHINFO_EXTENSION));
    switch($extension){
        case 'pdf': $icon = 'bi-file-earmark-pdf-fill text-danger'; break;
        case 'doc':
        case 'docx': $icon = 'bi-file-earmark-word-fill text-primary'; break;
        case 'xls':
        case 'xlsx': $icon = 'bi-file-earmark-excel-fill text-success'; break;
        case 'png':
        case 'jpg':
        case 'jpeg':
        case 'gif': $icon = 'bi-file-earmark-image-fill text-warning'; break;
        case 'txt': $icon = 'bi-file-earmark-text-fill text-secondary'; break;
        default: $icon = 'bi-file-earmark-fill text-muted';
    }
@endphp

<tr>
    <td>
        <i class="bi {{ $icon }} me-2"></i>
        <a href="{{ route('documentos.archivo.descargar', $archivo) }}" target="_blank">
            {{ $archivo->nombre_archivo }}
        </a>
    </td>

    <td>{{ $archivo->usuario->name }}</td>

    <td>
        <span class="badge bg-secondary">{{ strtoupper($extension) }}</span>
    </td>

    <td class="text-muted small">
        {{ $archivo->created_at->format('d/m/Y H:i') }}
    </td>
</tr>

