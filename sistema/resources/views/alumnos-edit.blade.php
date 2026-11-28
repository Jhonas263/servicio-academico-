@extends('layouts.app')

@section('title', 'Editar Alumno | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Editar Expediente: {{ $alumno->matricula }}</h1>
            <p class="sub">Actualiza datos personales o reemplaza archivos adjuntos.</p>
        </div>
        <a href="{{ route('alumnos') }}" class="btn">← Volver al listado</a>
    </div>

    @if ($errors->any())
        <div class="card" style="border-left: 4px solid var(--bad); color: var(--bad);">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">
        <form action="{{ route('alumnos.update', $alumno) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <label>Matrícula *
                    <input type="text" name="matricula" value="{{ old('matricula', $alumno->matricula) }}" required style="width:100%;">
                </label>
                <label>Nombres *
                    <input type="text" name="nombres" value="{{ old('nombres', $alumno->nombres) }}" required style="width:100%;">
                </label>
                <label>Apellido Paterno *
                    <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno', $alumno->apellido_paterno) }}" required style="width:100%;">
                </label>
                <label>Apellido Materno
                    <input type="text" name="apellido_materno" value="{{ old('apellido_materno', $alumno->apellido_materno) }}" style="width:100%;">
                </label>
                <label>Fecha de Nacimiento
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $alumno->fecha_nacimiento) }}" style="width:100%;">
                </label>
                <label>Estatus *
                    <select name="estatus" style="width:100%;">
                        <option value="Activo" {{ $alumno->estatus == 'Activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Baja" {{ $alumno->estatus == 'Baja' ? 'selected' : '' }}>Baja</option>
                        <option value="Egresado" {{ $alumno->estatus == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                    </select>
                </label>
                <label>Reemplazar Fotografía (JPG/PNG)
                    <input type="file" name="foto" accept="image/jpeg,image/png" style="width:100%;">
                </label>
                <label>Reemplazar Expediente PDF
