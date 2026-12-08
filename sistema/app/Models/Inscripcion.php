<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    protected $table = 'inscripciones';

    protected $fillable = [
        'alumno_id',
        'grupo_id',
        'fecha_inscripcion',
        'estatus',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function estaActiva(): bool
    {
        return $this->estatus === 'Activa';
    }
}
