<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asignaturas = Asignatura::all();
        return response()->json($asignaturas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $nombre, $nivel)
{
        $data = ['nombre' => $nombre, 'nivel' => $nivel];

        $validated = \Validator::make($data, [
            'nombre' => 'required|string|max:255',
            'nivel'  => 'required|string|max:255',
        ]);

        if ($validated->fails()) {
            return response()->json(['errors' => $validated->errors()], 422);
        }

        $asignatura = Asignatura::create($data);

        return ("Asignatura creada exitosamente");
    }

    /**
     * Display the specified resource.
     */
    public function show(Asignatura $asignatura)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asignatura $asignatura)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asignatura $asignatura)
    {
        //
    }
}
