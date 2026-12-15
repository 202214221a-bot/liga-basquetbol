<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\Partido;
use Symfony\Component\HttpFoundation\StreamedResponse;
class EstadisticaController extends Controller
{
    /**
     * Página de inicio: totales, líder actual y próximos partidos.
     */
    public function inicio()
    {
        $proximos = Partido::with(['equipoLocal', 'equipoVisitante'])
            ->where('estado', 'programado')
            ->orderBy('fecha_hora')
            ->limit(5)
            ->get();

        // El primero de la tabla de posiciones es el líder (null si no hay equipos)
        $lider = Partido::tablaPosiciones()->first();

        return view('inicio', [
            'resumen'  => $this->resumen(),
            'proximos' => $proximos,
            'lider'    => $lider,
        ]);
    }

    /**
     * Estadísticas: resumen, tabla de posiciones y últimos resultados.
     */
    public function index()
    {
        $posiciones = Partido::tablaPosiciones();

        $recientes = Partido::with(['equipoLocal', 'equipoVisitante'])
            ->where('estado', 'finalizado')
            ->orderByDesc('fecha_hora')
            ->limit(5)
            ->get();

        $resumen = $this->resumen();

        return view('estadisticas.index', compact('posiciones', 'recientes', 'resumen'));
    }


/**
 * Descarga la tabla de posiciones en formato CSV.
 */
public function exportarCSV(): StreamedResponse
{
    $posiciones = Partido::tablaPosiciones();

    return response()->streamDownload(function () use ($posiciones) {
        $archivo = fopen('php://output', 'w');

        // BOM UTF-8 para que Excel reconozca correctamente los acentos.
        fwrite($archivo, "\xEF\xBB\xBF");

        // Encabezados en el mismo orden que la tabla de pantalla.
        fputcsv($archivo, [
            '#',
            'Equipo',
            'PJ',
            'G',
            'P',
            'PF',
            'PC',
            'Dif',
            'Pts',
            'Racha',
        ], ';');

        foreach ($posiciones as $lugar => $fila) {
            fputcsv($archivo, [
                $lugar + 1,
                $fila->nombre,
                $fila->jugados,
                $fila->ganados,
                $fila->perdidos,
                $fila->a_favor,
                $fila->en_contra,
                ($fila->diferencia > 0 ? '+' : '') . $fila->diferencia,
                $fila->puntos_liga,
                empty($fila->racha) ? '—' : implode(', ', $fila->racha),
            ], ';');
        }

        fclose($archivo);
    }, 'posiciones.csv', [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}


    /**
     * Totales de la liga. Lo usan las dos páginas, por eso se escribe una sola vez.
     */
    private function resumen(): array
    {
        return [
            'equipos'     => Equipo::count(),
            'jugadores'   => Jugador::count(),
            'jugados'     => Partido::where('estado', 'finalizado')->count(),
            'programados' => Partido::where('estado', 'programado')->count(),
        ];
    }
}