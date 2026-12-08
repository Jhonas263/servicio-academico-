
@if($errors->any())

    <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">

        <strong>Revisa los siguientes datos:</strong>

        <ul style="padding-left:20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<div class="form-field" style="margin-bottom:20px;">

    <label for="nombre">Nombre del ciclo escolar</label>

    <input type="text"
           id="nombre"
           name="nombre"
           maxlength="20"
           placeholder="Ej. 2027-2028"
           value="{{ old('nombre', $ciclo->nombre ?? '') }}"
           required>

    @error('nombre')
        <small style="color:#b91c1c;">
            {{ $message }}
        </small>
    @enderror

</div>

<div class="form-field" style="margin-bottom:20px;">

    <label for="fecha_inicio">Fecha de inicio</label>

    <input type="date"
           id="fecha_inicio"
           name="fecha_inicio"
           value="{{ old('fecha_inicio', isset($ciclo) ? $ciclo->fecha_inicio->format('Y-m-d') : '') }}"
           required>

    @error('fecha_inicio')
        <small style="color:#b91c1c;">
            {{ $message }}
        </small>
    @enderror

</div>

<div class="form-field" style="margin-bottom:20px;">

    <label for="fecha_fin">Fecha de finalización</label>

    <input type="date"
           id="fecha_fin"
           name="fecha_fin"
           value="{{ old('fecha_fin', isset($ciclo) ? $ciclo->fecha_fin->format('Y-m-d') : '') }}"
           required>

    @error('fecha_fin')
        <small style="color:#b91c1c;">
            {{ $message }}
        </small>
    @enderror

</div>

<div style="display:flex; gap:12px; flex-wrap:wrap;">

    <button type="submit" class="btn p">
        {{ $textoBoton ?? 'Guardar' }}
    </button>

    <a href="{{ route('ciclos.index') }}" class="btn">
        Cancelar
    </a>

</div>
