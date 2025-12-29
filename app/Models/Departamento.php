<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'nivel',
        'departamento_padre_id',
    ];

    // Un departamento tiene muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class);
    }

    // Documentos asignados actualmente
    public function documentos()
    {
        return $this->hasMany(Documento::class, 'departamento_actual_id');
    }

    // Movimientos donde el departamento fue origen
    public function movimientosEnviados()
    {
        return $this->hasMany(Movimiento::class, 'de_departamento_id');
    }

    // Movimientos donde el departamento fue destino
    public function movimientosRecibidos()
    {
        return $this->hasMany(Movimiento::class, 'a_departamento_id');
    }

    // 🔽 Relación jerárquica
    public function padre()
    {
        return $this->belongsTo(Departamento::class, 'departamento_padre_id');
    }

    public function hijos()
    {
        return $this->hasMany(Departamento::class, 'departamento_padre_id');
    }
}
