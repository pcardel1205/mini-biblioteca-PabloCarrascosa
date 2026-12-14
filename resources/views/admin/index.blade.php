@extends('layouts.app')

@section('title', 'Panel - Minibiblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h1 class="mb-2">Panel de administración</h1>
        <hr class="divider mx-0" />

        <div class="row my-4">
            <div class="col-md-6 mb-3">
                <div class="p-4 border bg-light">
                    <h2 class="h5">Autores</h2>
                    <p class="fs-2 fw-bold mb-3">{{ $totalAutores }}</p>
                    <a href="{{ route('autor.index') }}" class="btn btn-secondary me-2">Listado</a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary">Alta de autor</a>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-4 border bg-light">
                    <h2 class="h5">Libros</h2>
                    <p class="fs-2 fw-bold mb-3">{{ $totalLibros }}</p>
                    <a href="{{ route('libro.index') }}" class="btn btn-secondary me-2">Listado</a>
                    <a href="{{ route('libro.create') }}" class="btn btn-primary">Alta de libro</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection