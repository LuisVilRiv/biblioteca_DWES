@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Nuevo autor</h1>
    <form method="POST" action="{{ route('autor.store') }}" class="mt-3">
        @csrf
        <div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="{{ old('nombre') }}">@error('nombre')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Apellidos</label><input class="form-control" name="apellidos" value="{{ old('apellidos') }}">@error('apellidos')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Nacionalidad</label><input class="form-control" name="nacionalidad" value="{{ old('nacionalidad') }}">@error('nacionalidad')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Fecha de nacimiento</label><input type="date" class="form-control" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">@error('fecha_nacimiento')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-secondary" href="{{ route('autor.index') }}">Cancelar</a>
    </form>
</div>
@endsection
