
@extends('plantillas.principal')

@section('contenido')
<div class="barra">
    <h2>Equipos</h2>

    @can('administrar')
        <a class="boton" href="{{ route('equipos.create') }}">+ Nuevo equipo</a>
    @endcan
</div>

{{-- Buscador de equipos --}}
<form method="GET" action="{{ route('equipos.index') }}" style="margin: 20px 0;">
    <input
        type="text"
        name="buscar"
        placeholder="Buscar por nombre o ciudad"
        value="{{ $buscar ?? '' }}"
        style="padding: 10px; width: 280px;"
    >

    <button type="submit" class="boton">Buscar</button>

    <a href="{{ route('equipos.index') }}" class="boton">Limpiar</a>
</form>

<table>
    <tr>
        <th>Nombre</th>
        <th>Ciudad</th>
        <th>Año de fundación</th>
        @can('administrar')
            <th></th>
        @endcan
    </tr>

    @forelse ($equipos as $equipo)
        <tr>
            <td><a href="{{ route('equipos.show', $equipo) }}">{{ $equipo->nombre }}</a></td>
            <td>{{ $equipo->ciudad }}</td>
            <td>{{ $equipo->anio_fundacion }}</td>

            @can('administrar')
                <td class="acciones">
                    <a href="{{ route('equipos.edit', $equipo) }}">Editar</a>

                    <form method="POST"
                          action="{{ route('equipos.destroy', $equipo) }}"
                          class="en-linea"
                          onsubmit="return confirm('¿Eliminar este equipo? También se borrarán sus jugadores y partidos.')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="enlace peligro">Eliminar</button>
                    </form>
                </td>
            @endcan
        </tr>
    @empty
        <tr>
            <td colspan="4">
                @if (!empty($buscar))
                    No se encontraron equipos
                @else
                    Aún no hay equipos registrados.
                @endif
            </td>
        </tr>
    @endforelse
</table>
@endsection
