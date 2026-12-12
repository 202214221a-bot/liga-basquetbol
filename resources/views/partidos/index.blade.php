@extends('plantillas.principal')

@section('contenido')

<div class="barra">
    <h2>Partidos</h2>
    <a class="boton" href="{{ route('partidos.create') }}">+ Nuevo partido</a>
</div>

{{-- Formulario de filtros --}}
<form method="GET" action="{{ route('partidos.index') }}"
      class="barra" style="margin-bottom: 20px; gap: 12px; flex-wrap: wrap;">

    <div>
        <label for="equipo">Equipo</label>
        <select name="equipo" id="equipo">
            <option value="">Todos</option>

            @foreach ($equipos as $equipo)
                <option value="{{ $equipo->id }}"
                    {{ request('equipo') == $equipo->id ? 'selected' : '' }}>
                    {{ $equipo->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="estado">Estado</label>
        <select name="estado" id="estado">
            <option value="">Todos</option>
            <option value="programado"
                {{ request('estado') == 'programado' ? 'selected' : '' }}>
                Programado
            </option>
            <option value="finalizado"
                {{ request('estado') == 'finalizado' ? 'selected' : '' }}>
                Finalizado
            </option>
        </select>
    </div>

    <div style="align-self: end;">
        <button type="submit" class="boton">Filtrar</button>
        <a href="{{ route('partidos.index') }}" class="boton">
            Limpiar
        </a>
    </div>
</form>

{{-- Tabla de partidos --}}
<table>
    <tr>
        <th>Fecha</th>
        <th>Local</th>
        <th>Resultado</th>
        <th>Visitante</th>
        <th>Estado</th>
        <th></th>
    </tr>

    @forelse ($partidos as $partido)
        <tr>
            <td>{{ $partido->fecha_hora->format('d/m/Y H:i') }}</td>

            <td>{{ $partido->equipoLocal?->nombre ?? 'Sin equipo' }}</td>

            <td class="puntaje">
                {{ $partido->estaFinalizado()
                    ? $partido->puntos_local . ' - ' . $partido->puntos_visitante
                    : 'vs' }}
            </td>

            <td>{{ $partido->equipoVisitante?->nombre ?? 'Sin equipo' }}</td>

            <td>
                {{ $partido->estaFinalizado() ? 'Finalizado' : 'Programado' }}
            </td>

            <td class="acciones">
                <a href="{{ route('partidos.edit', $partido) }}">Editar</a>

                <form method="POST"
                      action="{{ route('partidos.destroy', $partido) }}"
                      class="en-linea"
                      onsubmit="return confirm('¿Eliminar este partido?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="enlace peligro">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" style="text-align: center; padding: 20px;">
                No se encontraron partidos con los filtros seleccionados.
            </td>
        </tr>
    @endforelse
</table>
@endsection
