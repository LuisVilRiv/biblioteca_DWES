<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class AutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('autor.index', [
            'autores' => Autor::orderBy('apellidos')->orderBy('nombre')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('autor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:150', 'unique:autors,apellidos,NULL,id,nombre,'.$request->input('nombre')],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no pueden tener más de 150 caracteres.',
            'apellidos.unique' => 'Ya existe un autor con ese nombre y esos apellidos.',
            'nacionalidad.max' => 'La nacionalidad no puede tener más de 60 caracteres.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        try {
            Autor::create($validated);
            return redirect()->route('autor.index')->with('success', 'Autor creado correctamente.');
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->with('error', 'No se pudo guardar el autor por un error en la base de datos.');
        } catch (Throwable $exception) {
            report($exception);
            return back()->withInput()->with('error', 'No se pudo guardar el autor.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Autor $autor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Autor $autor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Autor $autor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Autor $autor)
    {
        //
    }
}
