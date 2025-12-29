<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'folio',
        'folioDocumento',
        'fecha',
        'tipo_documento',
        'remitente',
        'descripcion',
        'fecha_limite',
        'estado',
        'departamento_actual_id',
        'creado_por',
    ];
    protected $casts = [
        'fecha' => 'datetime',
        'fecha_limite' => 'date',
        'fecha_turnado' => 'datetime',
        'fecha_atendido' => 'datetime',
    ];


    // Departamento que actualmente tiene el documento
    public function departamentoActual()
    {
        return $this->belongsTo(Departamento::class, 'departamento_actual_id');
    }

    // Usuario (Dirección General) que creó el documento
    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    // Archivos asociados al documento
    public function archivos()
    {
        return $this->hasMany(Archivo::class);
    }

    // Movimientos (historial de turnos)
    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function diasRestantes(): int
    {
        $fechaLimite = Carbon::parse($this->fecha_limite)->startOfDay();
        $hoy = Carbon::today();

        return (int) $hoy->diffInDays($fechaLimite, false);
    }

    

}
