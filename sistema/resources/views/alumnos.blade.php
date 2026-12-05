@extends('layouts.app')

@section('title', 'Alumnos | Servicio Académico')

@section('content')
    <div class="head">
        <div>
            <h1>Gestión de Alumnos y Tutores</h1>
            <p class="sub">Expedientes, fotografías, documentación digital y contacto familiar.</p>
        </div>
    </div>

    @if (session('exito'))
        <div class="card" style="border-left: 4px solid var(--ok); color: var(--ok); font-weight: bold;">
            {{ session('exito') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="card" style="border-left: 4px solid var(--bad); color: var(--bad);">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario de Alta (Alumno + Tutor) --}}
    <section class="card">
        <h2>Registrar Nuevo Alumno</h2>
        <form action="{{ route('alumnos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <label>Matrícula *
                    <input type="text" name="matricula" placeholder="Ej. ALU-2026-002" value="{{ old('matricula') }}" required style="width:100%;">
                </label>
                <label>Nombres *
                    <input type="text" name="nombres" value="{{ old('nombres') }}" required style="width:100%;">
                </label>
                <label>Apellido Paterno *
                    <input type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required style="width:100%;">
                </label>
                <label>Apellido Materno
                    <input type="text" name="apellido_materno" value="{{ old('apellido_materno') }}" style="width:100%;">
                </label>
                <label>Fecha de Nacimiento
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" style="width:100%;">
                </label>
                <label>Fotografía (JPG/PNG, máx 2MB)
                    <input type="file" name="foto" accept="image/jpeg,image/png" style="width:100%;">
                </label>
                <label>Expediente PDF (máx 5MB)
                    <input type="file" name="documento" accept="application/pdf" style="width:100%;">
                </label>
            </div>

            <h3 style="margin-top: 20px; margin-bottom: 10px; font-size: 16px; color: var(--brand);">Datos del Padre o Tutor (Opcional)</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <label>Nombre del Tutor
                    <input type="text" name="tutor_nombre" placeholder="Ej. María Méndez" value="{{ old('tutor_nombre') }}" style="width:100%;">
                </label>
                <label>Teléfono de Contacto
                    <input type="text" name="tutor_telefono" placeholder="Ej. 871-123-4567" value="{{ old('tutor_telefono') }}" style="width:100%;">
                </label>
                <label>Parentesco
                    <select name="tutor_parentesco" style="width:100%;">
                        <option value="Madre">Madre</option>
                        <option value="Padre">Padre</option>
                        <option value="Tutor Legal">Tutor Legal</option>
                    </select>
                </label>
            </div>

            <br>
            <button type="submit" class="btn p">Guardar Expediente</button>
        </form>
    </section>

    {{-- Filtros de Búsqueda --}}
    <section class="card">
        <form action="{{ route('alumnos') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="buscar" placeholder="Buscar por matrícula o nombre..." value="{{ request('buscar') }}" style="flex: 1; min-width: 220px;">
            <select name="estatus">
                <option value="">Todos los estatus</option>
                <option value="Activo" {{ request('estatus') == 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Baja" {{ request('estatus') == 'Baja' ? 'selected' : '' }}>Baja</option>
                <option value="Egresado" {{ request('estatus') == 'Egresado' ? 'selected' : '' }}>Egresado</option>
            </select>
            <button type="submit" class="btn">Filtrar</button>
            <a href="{{ route('alumnos') }}" class="btn s" style="display:inline-flex; align-items:center;">Limpiar</a>
        </form>
    </section>

    {{-- Tabla Dinámica --}}
    <section class="card tw">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Matrícula</th>
                    <th>Nombre Completo</th>
                    <th>Tutor / Contacto</th>
                    <th>Expediente PDF</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alumnos as $alumno)
                    <tr>
                        <td>
                            @if ($alumno->foto_path)
                                <img src="{{ asset('storage/' . $alumno->foto_path) }}" alt="Foto" style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover;">
                            @else
                                <span style="color: var(--muted);">Sin foto</span>
                            @endif
                        </td>
                        <td><strong>{{ $alumno->matricula }}</strong></td>
                        <td>{{ $alumno->nombres }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</td>
                        <td>
                            @if ($alumno->tutores->isNotEmpty())
                                @php $tutor = $alumno->tutores->first(); @endphp
                                <strong>{{ $tutor->nombres }}</strong><br>
                                <small style="color: var(--muted);">{{ $tutor->pivot->parentesco }} • {{ $tutor->telefono }}</small>
                            @else
                                <span style="color: var(--muted);">Sin tutor</span>
                            @endif
                        </td>
                        <td>
                            @if ($alumno->documento_path)
                                <a href="{{ asset('storage/' . $alumno->documento_path) }}" target="_blank" class="btn s">Ver PDF</a>
                            @else
                                <span style="color: var(--muted);">Sin documento</span>
                            @endif
                        </td>
                        <td><span class="st {{ $alumno->estatus }}">{{ $alumno->estatus }}</span></td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('alumnos.edit', $alumno) }}" class="btn s">Editar</a>
                            @if ($alumno->estatus !== 'Baja')
                                <form action="{{ route('alumnos.baja', $alumno) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn s" style="color: var(--bad); border-color: var(--bad);" onclick="return confirm('¿Dar de baja lógica a este alumno?')">Baja</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--muted);">No se encontraron alumnos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
