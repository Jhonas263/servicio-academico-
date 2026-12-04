<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use SoftDeletes;

    protected $table = 'alumnos';

    protected $fillable = [
        'matricula',
        'nombre',
        'grado',
        'grupo',
        'ciclo',
        'estatus',
        'estado_financiero',
    ];

    protected $casts = [
        'grado' => 'integer',
    ];

    public const GRUPOS = [
        'A',
        'B'
    ];

    public const ESTATUS = [
        'Activo',
        'Inactivo',
        'Baja'
    ];

    public const ESTADOS_FINANCIEROS = [
        'Sin determinar',
        'Al corriente',
        'Pendiente',
        'Vencido'
    ];
}