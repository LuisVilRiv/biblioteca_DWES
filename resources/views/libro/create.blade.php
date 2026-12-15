@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Nuevo libro</h1>
    @if($autores->isEmpty())
        <div class="alert alert-warning">No hay autores. <a href="{{ route('autor.create') }}">Añade primero un autor</a>.</div>
    @else
    <form method="POST" action="{{ route('libro.store') }}" class="mt-3">
        @csrf
        <div class="mb-3"><label class="form-label">Autor</label><select class="form-select" name="autor_id"><option value="">Selecciona un autor</option>@foreach($autores as $autor)<option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>{{ $autor->nombre }} {{ $autor->apellidos }}</option>@endforeach</select>@error('autor_id')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Título</label><input class="form-control" name="titulo" value="{{ old('titulo') }}">@error('titulo')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">ISBN</label><input class="form-control" name="isbn" value="{{ old('isbn') }}">@error('isbn')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Año de publicación</label><input type="number" class="form-control" name="anio_publicacion" value="{{ old('anio_publicacion') }}">@error('anio_publicacion')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Páginas</label><input type="number" class="form-control" name="paginas" value="{{ old('paginas') }}">@error('paginas')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Sinopsis</label><textarea class="form-control" name="sinopsis" maxlength="2000">{{ old('sinopsis') }}</textarea>@error('sinopsis')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-secondary" href="{{ route('libro.index') }}">Cancelar</a>
    </form>
    @endif
</div>
@endsection
