@extends('plantillas.principal')

@section('contenido')
<div class="barra">
  <h2>Equipos</h2>

  @can('administrar')
    <a class="boton" href="{{ route('equipos.create') }}">+ Nuevo equipo</a>
  @endcan
</div>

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
    <td>{{ $equipo->nombre }}</td>
    <td>{{ $equipo->ciudad }}</td>
    <td>{{ $equipo->anio_fundacion }}</td>

    @can('administrar')
    <td class="acciones">
      <a href="{{ route('equipos.edit', $equipo) }}">Editar</a>

      <form method="POST" action="{{ route('equipos.destroy', $equipo) }}" class="en-linea"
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
    <td colspan="4">Aún no hay equipos registrados.</td>
  </tr>
  @endforelse
</table>
@endsection