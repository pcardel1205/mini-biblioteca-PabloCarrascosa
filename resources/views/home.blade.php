@extends('layouts.app')

@section('title', 'Home - Minibiblioteca')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h1 class="mb-3">Sesión iniciada</h1>
        <p class="text-muted">Usuario: {{ auth()->user()->name }}</p>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.index') }}" class="btn btn-primary">Ir al panel</a>
        @endif
    </div>
</section>
@endsection