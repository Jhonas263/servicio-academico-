<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumno::with('tutores');

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('matricula', 'like', "%{$termino}%")
                  ->orWhere('nombres', 'like', "%{$termino}%")
                  ->orWhere('apellido_paterno', 'like', "%{$termino}%");
                $grupoDefault = \App\Models\Grupo::first();
            if ($grupoDefault) {
                \App\Models\Inscripcion::create([
                    "alumno_id" => $alumno->id,
                    "grupo_id" => $grupoDefault->id,
                    "fecha_inscripcion" => now()->toDateString(),
                    "estatus" => "Activa",
                ]);
            }
        });
        }

        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        }

        $alumnos = $query->orderBy('id', 'desc')->get();
        return view('alumnos', compact('alumnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricula' => 'required|string|max:20|unique:alumnos,matricula',
            'nombres' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:60',
            'apellido_materno' => 'nullable|string|max:60',
            'fecha_nacimiento' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'documento' => 'nullable|mimes:pdf|max:5120',
            'tutor_nombre' => 'nullable|string|max:120',
            'tutor_telefono' => 'nullable|string|max:20',
            'tutor_parentesco' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () use ($request) {
            $datos = $request->only([
                'matricula', 'nombres', 'apellido_paterno', 'apellido_materno', 'fecha_nacimiento'
            ]);
            $datos['estatus'] = 'Activo';

            if ($request->hasFile('foto')) {
                $datos['foto_path'] = $request->file('foto')->store('alumnos/fotos', 'public');
            }

            if ($request->hasFile('documento')) {
                $datos['documento_path'] = $request->file('documento')->store('alumnos/documentos', 'public');
            }

            $alumno = Alumno::create($datos);

            // Si se capturó un tutor, lo creamos y vinculamos en alumno_tutor
            if ($request->filled('tutor_nombre')) {
                $tutor = Tutor::create([
                    'nombres' => $request->tutor_nombre,
                    'apellido_paterno' => '(Tutor registrado)',
                    'telefono' => $request->tutor_telefono ?? 'Sin teléfono',
                ]);

                $alumno->tutores()->attach($tutor->id, [
                    'parentesco' => $request->tutor_parentesco ?? 'Padre/Madre',
                    'es_principal' => true,
                ]);
            }
        });

        return redirect()->route('alumnos')->with('exito', 'Alumno y tutor registrados correctamente.');
    }

    public function edit(Alumno $alumno)
    {
        return view('alumnos-edit', compact('alumno'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $request->validate([
            'matricula' => 'required|string|max:20|unique:alumnos,matricula,' . $alumno->id,
            'nombres' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:60',
            'apellido_materno' => 'nullable|string|max:60',
            'fecha_nacimiento' => 'nullable|date',
            'estatus' => 'required|in:Activo,Baja,Egresado',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'documento' => 'nullable|mimes:pdf|max:5120',
        ]);

        $datos = $request->only([
            'matricula', 'nombres', 'apellido_paterno', 'apellido_materno', 'fecha_nacimiento', 'estatus'
        ]);

        if ($request->hasFile('foto')) {
            if ($alumno->foto_path) {
                Storage::disk('public')->delete($alumno->foto_path);
            }
            $datos['foto_path'] = $request->file('foto')->store('alumnos/fotos', 'public');
        }

        if ($request->hasFile('documento')) {
            if ($alumno->documento_path) {
                Storage::disk('public')->delete($alumno->documento_path);
            }
            $datos['documento_path'] = $request->file('documento')->store('alumnos/documentos', 'public');
        }

        $alumno->update($datos);

        return redirect()->route('alumnos')->with('exito', 'Expediente actualizado correctamente.');
    }

    public function bajaLogica(Alumno $alumno)
    {
        $alumno->update(['estatus' => 'Baja']);
        return redirect()->route('alumnos')->with('exito', 'El alumno fue dado de baja lógica.');
    }
}

