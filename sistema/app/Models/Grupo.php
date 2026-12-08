<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupos';

    protected $fillable = [
        'ciclo_escolar_id',
        'grado',
        'nombre_grupo',
        'capacidad',
    ];

    protected $casts = [
        'grado' => 'integer',
        'capacidad' => 'integer',
    ];

    public function cicloEscolar()
    {
        return $this->belongsTo(
            CicloEscolar::class,
            'ciclo_escolar_id'
        );
    }

    public function inscripciones()
    {
        return $this->hasMany(
            Inscripcion::class,
            'grupo_id'
        );
    }

    public function inscripcionesActivas()
    {
        return $this->inscripciones()
            ->where('estatus', 'Activa');
    }

    public function docentes()
    {
        return $this->belongsToMany(
            Docente::class,
            'grupo_docente',
            'grupo_id',
            'docente_id'
        )
        ->withPivot('tipo_asignacion')
        ->withTimestamps();
    }

    public function materias()
    {
        return $this->belongsToMany(
            Materia::class,
            'grupo_materias',
            'grupo_id',
            'materia_id'
        )
        ->withPivot('docente_id')
        ->withTimestamps();
    }

    public function getNombreCompletoAttribute(): string
    {
        return $this->grado . '° ' . $this->nombre_grupo;
    }

    public function tieneCupo(): bool
    {
        return $this->capacidad === null
            || $this->inscripcionesActivas()->count()
                < $this->capacidad;
    }
}