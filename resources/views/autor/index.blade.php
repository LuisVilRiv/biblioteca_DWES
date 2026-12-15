@extends('layouts.app')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center"><h1>Autores</h1><a class="btn btn-primary" href="{{ route('autor.create') }}">Nuevo autor</a></div>
    <table class="table table-striped mt-3">
        <thead><tr><th>Nombre</th><th>Apellidos</th><th>Nacionalidad</th><th>Fecha de nacimiento</th></tr></thead>
        <tbody>
        @forelse($autores as $autor)
            <tr><td>{{ $autor->nombre }}</td><td>{{ $autor->apellidos }}</td><td>{{ $autor->nacionalidad ?: '-' }}</td><td>{{ $autor->fecha_nacimiento ?: '-' }}</td></tr>
        @empty
            <tr><td colspan="4">No hay autores registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
