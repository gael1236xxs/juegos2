<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Juego; // Asegúrate de que el modelo Juego esté importado

class JuegoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $juegos = Juego::all();
        return view('juegos.index', compact('juegos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('juegos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
            'precio' => 'required|numeric',
        ]);

        Juego::create($request->all());

        return redirect()->route('juegos.index')
                         ->with('success', 'Juego creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $juego = Juego::findOrFail($id);
        return view('juegos.show', compact('juego'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $juego = Juego::findOrFail($id);
        return view('juegos.edit', compact('juego'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
            'precio' => 'required|numeric',
        ]);

        $juego = Juego::findOrFail($id);
        $juego->update($request->all());

        return redirect()->route('juegos.index')
                         ->with('success', 'Juego actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $juego = Juego::findOrFail($id);
        $juego->delete();

        return redirect()->route('juegos.index')
                         ->with('success', 'Juego eliminado exitosamente.');
    }
    
}
