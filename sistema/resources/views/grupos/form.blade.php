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

    <label for="ciclo_escolar_id">Ciclo escolar</label>

    <select name="ciclo_escolar_id"
            id="ciclo_escolar_id"
            required>

        <option value="">Selecciona un ciclo escolar</option>

        @foreach($ciclos as $ciclo)

            <option value="{{ $ciclo->id }}"
                @selected(old('ciclo_escolar_id', $grupo->ciclo_escolar_id ?? '') == $ciclo->id)>

                {{ $ciclo->nombre }}
                - {{ $ciclo->estaVigente() ? 'Vigente' : 'No vigente' }}

            </option>

        @endforeach

    </select>

</div>

<div class="form-field" style="margin-bottom:20px;">

    <label for="grado">Grado escolar</label>

    <select name="grado" id="grado" required>

        <option value="">Selecciona un grado</option>

        @for($i = 1; $i <= 6; $i++)

            <option value="{{ $i }}"
                @selected(old('grado', $grupo->grado ?? '') == $i)>

                {{ $i }}° grado

            </option>

        @endfor

    </select>

</div>

<div class="form-field" style="margin-bottom:20px;">

    <label for="nombre_grupo">Nombre del grupo</label>

    <input type="text"
           name="nombre_grupo"
           id="nombre_grupo"
           maxlength="10"
           placeholder="Ej. A, B o C"
           value="{{ old('nombre_grupo', $grupo->nombre_grupo ?? '') }}"
           style="text-transform:uppercase;"
           required>

    <small>
        Utiliza letras, números o guiones.
    </small>

</div>

<div class="form-field" style="margin-bottom:20px;">

    <label for="capacidad">Capacidad máxima</label>

    <input type="number"
           name="capacidad"
           id="capacidad"
           min="1"
           max="65535"
           placeholder="Ej. 30"
           value="{{ old('capacidad', $grupo->capacidad ?? '') }}">

    <small>
        Deja este campo vacío si el grupo no tiene límite de alumnos.
    </small>

</div>

<div style="display:flex; gap:12px; flex-wrap:wrap;">

    <button type="submit" class="btn p">
        {{ $textoBoton ?? 'Guardar' }}
    </button>

    <a href="{{ route('grupos') }}" class="btn">
        Cancelar
    </a>

</div>
