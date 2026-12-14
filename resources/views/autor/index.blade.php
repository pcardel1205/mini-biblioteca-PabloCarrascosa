@extends('layouts.app')

@section('title', 'Autores - Minibiblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Autores</h1>
            <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
        </div>

        @if ($autores->isEmpty())
            <p class="text-muted">No hay autores registrados.</p>
        @else
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Apellidos</th>
                        <th>Nombre</th>
                        <th>Nacionalidad</th>
                        <th>Fecha de nacimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($autores as $autor)
                        <tr>
                            <td>{{ $autor->apellidos }}</td>
                            <td>{{ $autor->nombre }}</td>
                            <td>{{ $autor->nacionalidad ?: '-' }}</td>
                            <td>{{ $autor->fecha_nacimiento ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</section>
@endsection