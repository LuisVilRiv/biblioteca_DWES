@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center"><h1>Libros</h1><a class="btn btn-primary" href="{{ route('libro.create') }}">Nuevo libro</a></div>
    <table class="table table-striped mt-3">
        <thead><tr><th>Título</th><th>Autor</th><th>ISBN</th><th>Año</th><th>Páginas</th></tr></thead>
        <tbody>
        @forelse($libros as $libro)
            <tr><td>{{ $libro->titulo }}</td><td>{{ $libro->autor->nombre }} {{ $libro->autor->apellidos }}</td><td>{{ $libro->isbn }}</td><td>{{ $libro->anio_publicacion }}</td><td>{{ $libro->paginas ?: '-' }}</td></tr>
        @empty
            <tr><td colspan="5">No hay libros registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
