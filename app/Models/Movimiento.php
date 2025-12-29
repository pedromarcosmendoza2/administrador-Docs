<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento_id',
        'de_departamento_id',
        'a_departamento_id',
        'fecha_turnado',
        'observaciones',
        'atendido_por',
        'fecha_atendido',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function deDepartamento()
    {
        return $this->belongsTo(Departamento::class, 'de_departamento_id');
    }

    public function aDepartamento()
    {
        return $this->belongsTo(Departamento::class, 'a_departamento_id');
    }

    public function atendidoPor()
    {
        return $this->belongsTo(User::class, 'atendido_por');
    }
}
