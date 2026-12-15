@extends('plantillas.principal')

@section('contenido')
<div class="barra">
    <h2>Equipos</h2>

    @can('administrar')
        <a class="boton" href="{{ route('equipos.create') }}">+ Nuevo equipo</a>
    @endcan
</div>

{{-- Buscador y filtro de favoritos --}}
<form method="GET" action="{{ route('equipos.index') }}"
      style="margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar por nombre o ciudad"
        value="{{ $buscar ?? '' }}"
        style="padding: 10px; width: 280px;"
    >

    @if ($soloFavoritos)
        <input type="hidden" name="favoritos" value="1">
    @endif

    <button type="submit" class="boton">Buscar</button>

    @if ($soloFavoritos)
        <a href="{{ route('equipos.index', ['buscar' => $buscar]) }}"
           class="boton">
            Ver todos los equipos
        </a>
    @else
        <a href="{{ route('equipos.index', ['buscar' => $buscar, 'favoritos' => 1]) }}"
           class="boton">
            ★ Solo mis favoritos
        </a>
    @endif

    <a href="{{ route('equipos.index') }}" class="boton">Limpiar</a>
</form>

@if (session('exito'))
    <div class="alerta exito">
        {{ session('exito') }}
    </div>
@endif

<table>
    <tr>
        <th>Favorito</th>
        <th>Nombre</th>
        <th>Ciudad</th>
        <th>Año de fundación</th>

        @can('administrar')
            <th>Acciones</th>
        @endcan
    </tr>

    @forelse ($equipos as $equipo)
        <tr>
            <td>
                <form method="POST"
                      action="{{ route('equipos.favorito', $equipo) }}"
                      class="en-linea">
                    @csrf

                    @if ($soloFavoritos)
                        <input type="hidden" name="favoritos" value="1">
                    @endif

                    <input type="hidden" name="buscar" value="{{ $buscar }}">

                    <button
                        type="submit"
                        title="{{ $equipo->es_favorito ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                        style="border: none; background: none; cursor: pointer; font-size: 24px; color: #e0a800;"
                    >
                        {{ $equipo->es_favorito ? '★' : '☆' }}
                    </button>
                </form>
            </td>

            <td>{{ $equipo->nombre }}</td>
            <td>{{ $equipo->ciudad }}</td>
            <td>{{ $equipo->anio_fundacion ?? 'No registrado' }}</td>

            @can('administrar')
                <td class="acciones">
                    <a href="{{ route('equipos.edit', $equipo) }}">Editar</a>

                    <form method="POST"
                          action="{{ route('equipos.destroy', $equipo) }}"
                          class="en-linea"
                          onsubmit="return confirm('¿Eliminar este equipo? También se borrarán sus asociaciones de favoritos.')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="enlace peligro">
                            Eliminar
                        </button>
                    </form>
                </td>
            @endcan
        </tr>
    @empty
        <tr>
            <td colspan="{{ auth()->user()->can('administrar') ? 5 : 4 }}"
                style="text-align: center; padding: 20px;">

                @if ($soloFavoritos && $buscar !== '')
                    No se encontraron equipos favoritos que coincidan con tu búsqueda.
                @elseif ($soloFavoritos)
                    Aún no tienes equipos favoritos.
                    Marca la estrella ☆ junto a un equipo para agregarlo a tus favoritos.
                @elseif ($buscar !== '')
                    No se encontraron equipos que coincidan con tu búsqueda.
                @else
                    Aún no hay equipos registrados.
                @endif

            </td>
        </tr>
    @endforelse
</table>
@endsection
