<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    /**
     * Muestra la lista de equipos ordenada por nombre.
     */
public function index(Request $request)
{
    $buscar = trim($request->input('buscar', ''));

    $equipos = Equipo::query()
        ->when($buscar !== '', function ($query) use ($buscar) {
            $texto = mb_strtolower($buscar);

            $query->where(function ($q) use ($texto) {
                $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$texto}%"])
                  ->orWhereRaw('LOWER(ciudad) LIKE ?', ["%{$texto}%"]);
            });
        })
        ->orderBy('nombre')
        ->get();

    return view('equipos.index', compact('equipos', 'buscar'));
}
    /**
     * Muestra el formulario para registrar un equipo nuevo.
     */
    public function create()
    {
        return view('equipos.formulario', ['equipo' => new Equipo()]);
    }

    /**
     * Valida los datos y guarda el equipo nuevo.
     */
    public function store(Request $request)
    {
        Equipo::create($this->validar($request));

        return redirect()->route('equipos.index')->with('exito', 'Equipo creado correctamente.');
    }

    /**
     * Muestra el formulario con los datos del equipo para modificarlos.
     */
    public function edit(Equipo $equipo)
    {
        return view('equipos.formulario', compact('equipo'));
    }

    /**
     * Valida los datos y actualiza el equipo.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $equipo->update($this->validar($request, $equipo));

        return redirect()->route('equipos.index')->with('exito', 'Equipo actualizado correctamente.');
    }

        /**
     * Elimina el equipo.
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')->with('exito', 'Equipo eliminado correctamente.');
    }

    /**
     * Reglas de validación compartidas por crear y editar.
     */
    private function validar(Request $request, ?Equipo $equipo = null): array
    {
        return $request->validate([
            'nombre'         => ['required', 'string', 'max:100', Rule::unique('equipos', 'nombre')->ignore($equipo?->id)],
            'ciudad'         => ['required', 'string', 'max:100'],
            'anio_fundacion' => ['nullable', 'integer', 'between:1891,' . date('Y')],
        ], [
            'nombre.required'        => 'El nombre del equipo es obligatorio.',
            'nombre.unique'          => 'Ya existe un equipo con ese nombre.',
            'ciudad.required'        => 'La ciudad es obligatoria.',
            'anio_fundacion.integer' => 'El año de fundación debe ser un número.',
            'anio_fundacion.between' => 'El año de fundación debe estar entre 1891 y ' . date('Y') . '.',
        ]);
    }
        /**
     * Muestra el detalle de un equipo: su plantilla y sus últimos resultados.
     */
    public function show(Equipo $equipo)
    {
        $jugadores = $equipo->jugadores()->orderBy('dorsal')->get();

        $ultimos = Partido::with(['equipoLocal', 'equipoVisitante'])
            ->where('estado', 'finalizado')
            ->where(function ($consulta) use ($equipo) {
                $consulta->where('equipo_local_id', $equipo->id)
                         ->orWhere('equipo_visitante_id', $equipo->id);
            })
            ->orderByDesc('fecha_hora')
            ->limit(5)
            ->get();

        return view('equipos.detalle', compact('equipo', 'jugadores', 'ultimos'));
    }
}