<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'grupos';

    protected $guarded = [];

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
}
