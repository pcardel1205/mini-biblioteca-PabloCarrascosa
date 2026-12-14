<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('autor')
            ->orderBy('titulo')
            ->get();

        return view('libro.index', compact('libros'));
    }

    public function create()
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('libro.create', compact('autores'));
    }

    public function store(Request $request)
    {
        $anioActual = (int) date('Y');

        $validated = $request->validate([
            'autor_id' => [
                'required',
                'integer',
                'exists:autor,id',
            ],
            'titulo' => [
                'required',
                'string',
                'max:200',
            ],
            'isbn' => [
                'required',
                'string',
                'regex:/^(\d{10}|\d{13})$/',
                'unique:libro,isbn',
            ],
            'anio_publicacion' => [
                'required',
                'integer',
                'min:1000',
                'max:' . $anioActual,
            ],
            'paginas' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'sinopsis' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'autor_id.required' => 'Debes seleccionar un autor.',
            'autor_id.integer' => 'El autor seleccionado no es válido.',
            'autor_id.exists' => 'El autor seleccionado no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser un texto válido.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.regex' => 'El ISBN debe tener 10 o 13 dígitos sin guiones.',
            'isbn.unique' => 'Ese ISBN ya está registrado.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.min' => 'El año de publicación debe ser al menos 1000.',
            'anio_publicacion.max' => 'El año de publicación no puede ser posterior a ' . $anioActual . '.',
            'paginas.integer' => 'Las páginas deben ser un número entero.',
            'paginas.min' => 'El número de páginas debe ser al menos 1.',
            'sinopsis.string' => 'La sinopsis debe ser un texto válido.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        try {
            Libro::create($validated);

            return redirect()
                ->route('libro.index')
                ->with('success', 'Libro guardado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Error de base de datos al guardar el libro.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Error inesperado al guardar el libro.');
        }
    }
}