@extends('layouts.app')

@section('title', 'Libros - Minibiblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Libros</h1>
            <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
        </div>

        @if ($libros->isEmpty())
            <p class="text-muted">No hay libros registrados.</p>
        @else
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>ISBN</th>
                        <th>Año</th>
                        <th>Páginas</th>
                        <th>Sinopsis</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libros as $libro)
                        <tr>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->autor->apellidos }}, {{ $libro->autor->nombre }}</td>
                            <td>{{ $libro->isbn }}</td>
                            <td>{{ $libro->anio_publicacion }}</td>
                            <td>{{ $libro->paginas ?: '-' }}</td>
                            <td>{{ $libro->sinopsis ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</section>
@endsection