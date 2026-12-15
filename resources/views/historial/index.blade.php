@extends('plantillas.principal')

@section('contenido')

<div style="max-width: 850px; margin: 25px auto;">

    <div class="barra">
        <h2>Comparar equipos</h2>
    </div>

    <p class="subtitulo">
        Consulta los enfrentamientos anteriores entre dos equipos.
    </p>

    @if ($errors->any())
        <div class="mensaje error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="tarjeta destacado">
        <form method="GET" action="{{ route('historial.index') }}">

            <label for="equipo_a">Equipo A</label>
            <select name="equipo_a" id="equipo_a" required>
                <option value="">Selecciona un equipo</option>
                @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id }}"
                        @selected(request('equipo_a') == $equipo->id)>
                        {{ $equipo->nombre }}
                    </option>
                @endforeach
            </select>

            <label for="equipo_b">Equipo B</label>
            <select name="equipo_b" id="equipo_b" required>
                <option value="">Selecciona otro equipo</option>
                @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id }}"
                        @selected(request('equipo_b') == $equipo->id)>
                        {{ $equipo->nombre }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Comparar</button>
        </form>
    </div>

    @if ($equipoA && $equipoB)

        @if ($partidos->isNotEmpty())

            <div class="tarjeta destacado">
                <h2>Resumen de enfrentamientos</h2>

                <div style="display: flex; justify-content: space-around; text-align: center; gap: 15px;">
                    <div>
                        <h3>{{ $equipoA->nombre }}</h3>
                        <h2>{{ $victoriasA }}</h2>
                        <small>Victorias</small>
                    </div>

                    <div>
                        <h3>Empates</h3>
                        <h2>0</h2>
                        <small>En básquetbol no hay empates</small>
                    </div>

                    <div>
                        <h3>{{ $equipoB->nombre }}</h3>
                        <h2>{{ $victoriasB }}</h2>
                        <small>Victorias</small>
                    </div>
                </div>
            </div>

            <div class="tarjeta">
                <h2>Partidos anteriores</h2>

                @foreach ($partidos as $partido)
                    <div style="padding: 15px 0; border-bottom: 1px solid #ddd;">

                        <p>
                            <strong>
                                {{ $partido->fecha_hora->format('d/m/Y H:i') }}
                            </strong>
                        </p>

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                            <strong>{{ $partido->equipoLocal->nombre }}</strong>

                            <h2>
                                {{ $partido->puntos_local }}
                                -
                                {{ $partido->puntos_visitante }}
                            </h2>

                            <strong>{{ $partido->equipoVisitante->nombre }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>

        @else

            <div class="tarjeta">
                <h3>Sin enfrentamientos anteriores</h3>
                <p>
                    {{ $equipoA->nombre }} y {{ $equipoB->nombre }}
                    todavía no tienen partidos finalizados entre sí.
                </p>
            </div>

        @endif

    @endif

</div>

@endsection
