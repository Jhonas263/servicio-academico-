<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloEscolar extends Model
{
    protected $table = 'ciclos_escolares';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function grupos()
    {
        return $this->hasMany(
            Grupo::class,
            'ciclo_escolar_id'
        );
    }

    public function estaVigente(): bool
    {
        return $this->activo
            && $this->fecha_inicio->lte(today())
            && $this->fecha_fin->gte(today());
    }
}