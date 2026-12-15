<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('libro.index', [
            'libros' => Libro::with('autor')->orderBy('titulo')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('libro.create', [
            'autores' => Autor::orderBy('apellidos')->orderBy('nombre')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'autor_id' => ['required', 'integer', 'exists:autors,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => ['required', 'string', 'regex:/^\d{10}(\d{3})?$|^\d{13}$/', 'unique:libros,isbn'],
            'anio_publicacion' => ['required', 'integer', 'between:1000,'.date('Y')],
            'paginas' => ['nullable', 'integer', 'min:1'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ], [
            'autor_id.required' => 'Debes seleccionar un autor.',
            'autor_id.exists' => 'El autor seleccionado no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede tener más de 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.size' => 'El ISBN debe tener 13 caracteres.',
            'isbn.regex' => 'El ISBN debe contener solo dígitos y tener 10 o 13 cifras.',
            'isbn.unique' => 'Ya existe un libro con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.between' => 'El año debe estar entre 1000 y el año actual.',
            'paginas.min' => 'Las páginas deben ser como mínimo 1.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        try {
            Libro::create($validated);
            return redirect()->route('libro.index')->with('success', 'Libro creado correctamente.');
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->with('error', 'No se pudo guardar el libro por un error en la base de datos.');
        } catch (Throwable $exception) {
            report($exception);
            return back()->withInput()->with('error', 'No se pudo guardar el libro.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        //
    }
}
