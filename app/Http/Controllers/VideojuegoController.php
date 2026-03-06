<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Videojuego;

class VideojuegoController extends Controller
{
    
    public function index() {
        
        $juegos = Videojuego::all();
        return view('index', compact('juegos')); // el comando compact es para pasar la variable a la vista, es como un array asociativo, pero con una sintaxis más sencilla 

    }

    public function create() {
        return view('create');
    }

    public function store(Request $request) {

        $request->validate([
            'titulo' => 'required|min:3', // Obligatorio y mínimo 3 letras
            'desarrolladora' => 'required',
            'anio' => 'required|integer|min:1950|max:2026',
            'precio' => 'required|numeric|min:0',
        ]);

        Videojuego::create([
            'titulo' => $request->titulo,
            'desarrolladora' => $request->desarrolladora,
            'anio' => $request->anio,
            'genero' => $request->genero,
            'precio' => $request->precio,
            'completado' => $request->has('completado') // true si está marcado, false si no
        ]);

        return redirect()->route('juegos.index');

    }

    // Recibe el ID, busca y elimina
    public function destroy($id) {
        // 1. Buscamos el juego. Si no existe, da error 404 automáticamente.
        $juego = Videojuego::findOrFail($id);
        
        // 2. Lo eliminamos
        $juego->delete();
        
        // 3. Volvemos atrás a la lista
        return redirect()->route('juegos.index');
    }

}
