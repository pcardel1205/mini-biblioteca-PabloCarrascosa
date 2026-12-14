@extends('layouts.app')

@section('title', 'Inicio - Minibiblioteca')

@section('content')
<header class="masthead">
    <div class="container px-4 px-lg-5 h-100">
        <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end">
                <h1 class="text-white fw-bold">Minibiblioteca</h1>
                <hr class="divider" />
            </div>
            <div class="col-lg-8 align-self-baseline">
                <p class="text-white-75 mb-5">Catálogo de autores y libros de la biblioteca.</p>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a class="btn btn-primary btn-xl" href="{{ route('admin.index') }}">Ir al Panel</a>
                    @else
                        <a class="btn btn-primary btn-xl" href="{{ route('home') }}">Ir a Inicio</a>
                    @endif
                @else
                    <a class="btn btn-primary btn-xl" href="{{ route('login') }}">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>
</header>
@endsection