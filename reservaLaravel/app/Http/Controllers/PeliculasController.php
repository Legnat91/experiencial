<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;


class PeliculasController extends Controller
{

    public function index()
    {
        $peliculas = Pelicula::all();

        return view('peliculas', compact('peliculas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|string',
        'director' => 'required|string',
        'anio' => 'nullable|integer',
        'duracion' => 'nullable|integer'
    ]);

    Pelicula::create([
        'titulo' => $request->titulo,
        'director' => $request->director,
        'anio' => $request->anio,
        'duracion' => $request->duracion,
    ]);

    return redirect('/peliculas');
}



        //         public function store(Request $request)
        // {
        //     $datos = $request->validate([
        //         'titulo' => 'required|string',
        //         'director' => 'required|string',
        //         'anio' => 'integer',
        //         'duracion' => 'integer'
        //     ]);

        //     Pelicula::create([
        //         'titulo' => $datos['titulo'],
        //         'director' => $datos['director'],
        //         'anio' => $datos['anio'],
        //         'duracion' => $datos['duracion'],
        //     ]);

        //     return redirect('/peliculas');
        // }


}
