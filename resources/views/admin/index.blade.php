@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Panel de administración</h1>
    <div class="row g-3 mt-2">
        <div class="col-md-6"><div class="card"><div class="card-body"><h5>Autores</h5><p class="display-6">{{ $autores }}</p></div></div></div>
        <div class="col-md-6"><div class="card"><div class="card-body"><h5>Libros</h5><p class="display-6">{{ $libros }}</p></div></div></div>
    </div>
</div>
@endsection
