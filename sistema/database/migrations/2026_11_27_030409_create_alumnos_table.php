<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {

            $table->id();
            $table->string('matricula', 30)->unique();
            $table->string('nombre', 150);
            $table->unsignedTinyInteger('grado');
            $table->string('grupo', 10);
            $table->string('ciclo', 9);
            $table->string('estatus', 20)->default('Activo');

            $table->string('estado_financiero', 30)
                  ->default('Sin determinar');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['grado', 'grupo']);
            $table->index('ciclo');
            $table->index('estatus');
            $table->index('estado_financiero');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
