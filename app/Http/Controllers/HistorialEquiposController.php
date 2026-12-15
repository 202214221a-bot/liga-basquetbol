<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\Request;

class HistorialEquiposController extends Controller
{
    public function index(Request $request)
    {
        $equipos = Equipo::orderBy('nombre')->get();

        $partidos = collect();
        $equipoA = null;
        $equipoB = null;
        $victoriasA = 0;
        $victoriasB = 0;

        if ($request->filled('equipo_a') || $request->filled('equipo_b')) {
            $datos = $request->validate([
                'equipo_a' => ['required', 'integer', 'exists:equipos,id'],
                'equipo_b' => ['required', 'integer', 'exists:equipos,id', 'different:equipo_a'],
            ], [
                'equipo_a.required' => 'Selecciona el primer equipo.',
                'equipo_b.required' => 'Selecciona el segundo equipo.',
                'equipo_a.exists' => 'El primer equipo no existe.',
                'equipo_b.exists' => 'El segundo equipo no existe.',
                'equipo_b.different' => 'Debes seleccionar dos equipos diferentes.',
            ]);

            $equipoA = Equipo::findOrFail($datos['equipo_a']);
            $equipoB = Equipo::findOrFail($datos['equipo_b']);

            $partidos = Partido::with(['equipoLocal', 'equipoVisitante'])
                ->where('estado', 'finalizado')
                ->where(function ($query) use ($equipoA, $equipoB) {
                    $query->where(function ($q) use ($equipoA, $equipoB) {
                        $q->where('equipo_local_id', $equipoA->id)
                          ->where('equipo_visitante_id', $equipoB->id);
                    })->orWhere(function ($q) use ($equipoA, $equipoB) {
                        $q->where('equipo_local_id', $equipoB->id)
                          ->where('equipo_visitante_id', $equipoA->id);
                    });
                })
                ->orderByDesc('fecha_hora')
                ->get();

            foreach ($partidos as $partido) {
                if ($partido->puntos_local > $partido->puntos_visitante) {
                    $ganador = $partido->equipo_local_id;
                } else {
                    $ganador = $partido->equipo_visitante_id;
                }

                if ($ganador == $equipoA->id) {
                    $victoriasA++;
                } elseif ($ganador == $equipoB->id) {
                    $victoriasB++;
                }
            }
        }

        return view('historial.index', compact(
            'equipos',
            'partidos',
            'equipoA',
            'equipoB',
            'victoriasA',
            'victoriasB'
        ));
    }
}
