<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CicloEscolar extends Model
{
    protected $table = 'ciclos_escolares';

    protected $guarded = [];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function grupos()
    {
        return $this->hasMany(
            Grupo::class,
            'ciclo_escolar_id'
        );
    }
}
