@extends('plantillas.principal')

@section('contenido')
<div class="barra">
  <h2>Partidos</h2>

  @can('administrar')
    <a class="boton" href="{{ route('partidos.create') }}">+ Nuevo partido</a>
  @endcan
</div>

<table>
  <tr>
    <th>Fecha</th>
    <th>Local</th>
    <th>Resultado</th>
    <th>Visitante</th>
    <th>Estado</th>
    @can('administrar')
      <th></th>
    @endcan
  </tr>

  @forelse ($partidos as $partido)
  <tr>
    <td>{{ $partido->fecha_hora->format('d/m/Y H:i') }}</td>
    <td>{{ $partido->equipoLocal->nombre }}</td>
    <td class="puntaje">
      {{ $partido->estaFinalizado() ? $partido->puntos_local . ' - ' . $partido->puntos_visitante : 'vs' }}
    </td>
    <td>{{ $partido->equipoVisitante->nombre }}</td>
    <td><span class="etiqueta {{ $partido->estado }}">{{ $partido->estaFinalizado() ? 'Finalizado' : 'Programado' }}</span></td>

    @can('administrar')
    <td class="acciones">
      <a href="{{ route('partidos.edit', $partido) }}">Editar</a>

      <form method="POST" action="{{ route('partidos.destroy', $partido) }}" class="en-linea"
            onsubmit="return confirm('¿Eliminar este partido?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="enlace peligro">Eliminar</button>
      </form>
    </td>
    @endcan
  </tr>
  @empty
  <tr>
    <td colspan="6">Aún no hay partidos registrados.</td>
  </tr>
  @endforelse
</table>
@endsection