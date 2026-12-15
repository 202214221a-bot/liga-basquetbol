@extends('plantillas.principal')

@section('contenido')
<div class="barra">
  <h2>Jugadores</h2>

  @can('administrar')
    @if ($equipo)
      <a class="boton" href="{{ route('jugadores.create', $equipo) }}">+ Nuevo jugador</a>
    @endif
  @endcan
</div>

@if ($equipos->isEmpty())
  @can('administrar')
    <p>Primero <a href="{{ route('equipos.create') }}">registra un equipo</a> para poder agregar jugadores.</p>
  @else
    <p>Todavía no hay equipos registrados.</p>
  @endcan
@else
  <form method="GET" action="{{ route('jugadores.index') }}" class="filtro">
    <label>Equipo
      <select name="equipo_id" onchange="this.form.submit()">
        @foreach ($equipos as $e)
          <option value="{{ $e->id }}" @selected($equipo && $e->id === $equipo->id)>{{ $e->nombre }}</option>
        @endforeach
      </select>
    </label>
  </form>

  <table>
    <tr>
      <th>#</th>
      <th>Nombre</th>
      <th>Posición</th>
      <th>Estatura</th>
      @can('administrar')
        <th></th>
      @endcan
    </tr>

    @forelse ($jugadores as $jugador)
    <tr>
      <td><span class="dorsal">{{ $jugador->dorsal }}</span></td>
      <td>{{ $jugador->nombre }}</td>
      <td>{{ $jugador->posicion }}</td>
      <td>{{ $jugador->estatura_cm ? $jugador->estatura_cm . ' cm' : '—' }}</td>

      @can('administrar')
      <td class="acciones">
        <a href="{{ route('jugadores.edit', $jugador) }}">Editar</a>

        <form method="POST" action="{{ route('jugadores.destroy', $jugador) }}" class="en-linea"
              onsubmit="return confirm('¿Eliminar a este jugador?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="enlace peligro">Eliminar</button>
        </form>
      </td>
      @endcan
    </tr>
    @empty
    <tr>
      <td colspan="5">Este equipo todavía no tiene jugadores.</td>
    </tr>
    @endforelse
  </table>
@endif
@endsection