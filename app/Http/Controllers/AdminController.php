<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'autores' => Autor::count(),
            'libros' => Libro::count(),
        ]);
    }
}
