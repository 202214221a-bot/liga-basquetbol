@extends('plantillas.principal')

@section('contenido')

<div style="max-width: 650px; margin: 25px auto;">
    <!-- Aquí van los dos formularios -->

    <div class="barra">
        <h2>Mi perfil</h2>
    </div>

    <p class="subtitulo">
        Administra tu información personal y la seguridad de tu cuenta.
    </p>

    <div class="tarjeta destacado">
        <h2>Información personal</h2>

        <form method="POST" action="{{ route('perfil.nombre') }}">
            @csrf
            @method('PUT')

            <label for="name">
                Nombre completo
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    maxlength="100"
                    required
                >
            </label>

            <button type="submit">Guardar nombre</button>
        </form>
    </div>

    <div class="tarjeta destacado">
        <h2>Cambiar contraseña</h2>

        <form method="POST" action="{{ route('perfil.contrasena') }}">
            @csrf
            @method('PUT')

            <label for="password_actual">
                Contraseña actual
                <input type="password" id="password_actual"
                       name="password_actual" required>
            </label>

            <label for="password_nueva">
                Nueva contraseña
                <input type="password" id="password_nueva"
                       name="password_nueva" minlength="6" required>
                <small>Mínimo 6 caracteres.</small>
            </label>

            <label for="password_nueva_confirmation">
                Confirmar nueva contraseña
                <input type="password"
                       id="password_nueva_confirmation"
                       name="password_nueva_confirmation"
                       minlength="6" required>
            </label>

            <button type="submit">Actualizar contraseña</button>
        </form>
    </div>

</div>

@endsection
