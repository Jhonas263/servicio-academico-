@if ($errors->any())

    <div role="alert"
         style="border-left:4px solid #dc2626; padding:12px; margin-bottom:15px;">

        <strong>Revisa los siguientes errores:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<div style="display:grid; gap:16px; max-width:650px;">

    <div>

        <label for="name">Nombre completo</label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $usuario->name ?? '') }}"
               maxlength="255"
               required
               style="width:100%; padding:10px;">

    </div>

    <div>

        <label for="email">Correo electrónico</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email', $usuario->email ?? '') }}"
               maxlength="255"
               required
               style="width:100%; padding:10px;">

    </div>

    <div>

        <label for="rol">Rol del usuario</label>

        @if (isset($usuario) && auth()->id() === $usuario->id)

            <input type="text"
                   value="{{ $usuario->nombre_rol }}"
                   readonly
                   style="width:100%; padding:10px;">

            <input type="hidden"
                   name="rol"
                   value="{{ $usuario->rol }}">

            <small>No puedes modificar tu propio rol.</small>

        @else

            <select id="rol"
                    name="rol"
                    required
                    style="width:100%; padding:10px;">

                <option value="">Selecciona un rol</option>

                @foreach ($roles as $clave => $nombre)

                    <option value="{{ $clave }}"
                        @selected(old('rol', $usuario->rol ?? '') === $clave)>

                        {{ $nombre }}

                    </option>

                @endforeach

            </select>

        @endif

    </div>

    @unless (isset($usuario))

        <div>

            <label for="password">Contraseña inicial</label>

            <input type="password"
                   id="password"
                   name="password"
                   minlength="10"
                   autocomplete="new-password"
                   required
                   style="width:100%; padding:10px;">

            <small>
                Mínimo 10 caracteres, mayúsculas, minúsculas,
                números y símbolos.
            </small>

        </div>

        <div>

            <label for="password_confirmation">
                Confirmar contraseña
            </label>

            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   autocomplete="new-password"
                   required
                   style="width:100%; padding:10px;">

        </div>

        <p>
            El usuario deberá configurar Google Authenticator
            durante su primer inicio de sesión.
        </p>

    @endunless

    <div style="display:flex; gap:10px; flex-wrap:wrap;">

        <button type="submit" class="btn">
            Guardar usuario
        </button>

        <a href="{{ route('usuarios.index') }}" class="btn">
            Cancelar
        </a>

    </div>

</div>
