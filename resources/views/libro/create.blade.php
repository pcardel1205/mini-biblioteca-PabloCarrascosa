@extends('layouts.app')

@section('title', 'Nuevo libro - Minibiblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h1 class="mb-4">Alta de libro</h1>

        @if ($autores->isEmpty())
            <div class="alert alert-warning col-lg-8">
                No hay autores registrados. Debes dar de alta un autor antes de crear un libro.
                <div class="mt-2">
                    <a href="{{ route('autor.create') }}" class="btn btn-primary btn-sm">Dar de alta un autor</a>
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('libro.store') }}" class="col-lg-8">
                @csrf

                <div class="mb-3">
                    <label for="autor_id" class="form-label">Autor</label>
                    <select id="autor_id" name="autor_id" class="form-select @error('autor_id') is-invalid @enderror">
                        <option value="">Selecciona un autor</option>
                        @foreach ($autores as $autor)
                            <option value="{{ $autor->id }}" {{ old('autor_id') == $autor->id ? 'selected' : '' }}>
                                {{ $autor->apellidos }}, {{ $autor->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('autor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}"
                        class="form-control @error('titulo') is-invalid @enderror">
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}"
                        class="form-control @error('isbn') is-invalid @enderror">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="anio_publicacion" class="form-label">Año de publicación</label>
                    <input type="number" id="anio_publicacion" name="anio_publicacion" value="{{ old('anio_publicacion') }}"
                        class="form-control @error('anio_publicacion') is-invalid @enderror">
                    @error('anio_publicacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="paginas" class="form-label">Páginas</label>
                    <input type="number" id="paginas" name="paginas" value="{{ old('paginas') }}"
                        class="form-control @error('paginas') is-invalid @enderror">
                    @error('paginas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="sinopsis" class="form-label">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" rows="4"
                        class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                    @error('sinopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('libro.index') }}" class="btn btn-secondary ms-2">Volver</a>
            </form>
        @endif
    </div>
</section>
@endsection