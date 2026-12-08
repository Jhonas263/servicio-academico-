<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscripciones', function (Blueprint $table) {
            $table->unique(
                ['alumno_id', 'grupo_id'],
                'inscripciones_alumno_grupo_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('inscripciones', function (Blueprint $table) {
            $table->dropUnique(
                'inscripciones_alumno_grupo_unique'
            );
        });
    }
};
