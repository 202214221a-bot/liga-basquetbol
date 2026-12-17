@extends('plantillas.principal')

@section('contenido')
<p><a href="{{ route('equipos.index') }}">← Volver a equipos</a></p>

<h2>{{ $equipo->nombre }}</h2>
<p class="subtitulo">
  {{ $equipo->ciudad }}
  @if ($equipo->anio_fundacion)
    · Fundado en {{ $equipo->anio_fundacion }}
  @endif
  · {{ $jugadores->count() }} {{ $jugadores->count() === 1 ? 'jugador' : 'jugadores' }}
</p>

<div class="dos-columnas">
  <div>
    <h3 class="titulo-panel">Plantilla</h3>

    <table>
      <tr>
        <th>#</th>
        <th>Nombre</th>
        <th>Posición</th>
      </tr>

      @forelse ($jugadores as $jugador)
      <tr>
        <td><span class="dorsal">{{ $jugador->dorsal }}</span></td>
        <td>{{ $jugador->nombre }}</td>
        <td>{{ $jugador->posicion }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="3">Este equipo todavía no tiene jugadores.</td>
      </tr>
      @endforelse
    </table>
  </div>

  <div>
    <h3 class="titulo-panel">Últimos partidos</h3>

    <table>
      <tr>
        <th>Partido</th>
        <th>Resultado</th>
      </tr>

      @forelse ($ultimos as $partido)
        @php
          $esLocal = (int) $partido->equipo_local_id === $equipo->id;
          $propios = $esLocal ? $partido->puntos_local : $partido->puntos_visitante;
          $rival = $esLocal ? $partido->puntos_visitante : $partido->puntos_local;
          $gano = $propios > $rival;
        @endphp
        <tr>
          <td>
            {{ $partido->equipoLocal->nombre }}
            <strong>{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</strong>
            {{ $partido->equipoVisitante->nombre }}
          </td>
          <td><span class="etiqueta {{ $gano ? 'finalizado' : 'derrota' }}">{{ $gano ? 'G' : 'P' }}</span></td>
        </tr>
      @empty
      <tr>
        <td colspan="2">Este equipo todavía no tiene partidos finalizados.</td>
      </tr>
      @endforelse
    </table>
  </div>
</div>
@endsection