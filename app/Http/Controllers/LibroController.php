<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (isset($request->buscar)) {
            $libros = DB::select("select * from libros where titulo LIKE '%$request->buscar%' order by id ASC");
        } else {
            $libros = DB::select("select * from libros order by id DESC");
        }
        //return $libros;
        return view("libros.lista", compact("libros"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("libros.nuevo");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Consulta sql para guardar libro
        $titulo = $request->titulo;
        $cant_pagina = $request->cant_pagina;
        $gestion = $request->gestion;
        DB::insert("INSERT INTO libros (titulo, cant_pagina, gestion) values ('$titulo', '$cant_pagina', $gestion)");
        return redirect("/libros");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $libro = DB::select("SELECT * FROM libros WHERE id=$id");
        return view("libros.editar", compact("libro"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::update("update libros set titulo='$request->titulo', cant_pagina=$request->cant_pagina, gestion='$request->gestion' where id = $id");
        return redirect("/libros");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::delete("DELETE FROM libros WHERE id= $id");
        return redirect("/libros");
    }
}
