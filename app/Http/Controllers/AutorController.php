<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::orderBy('apellidos')
            ->orderBy('nombre')
            ->get();

        return view('autor.index', compact('autores'));
    }

    public function create()
    {
        return view('autor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('autor')->where(function ($query) use ($request) {
                    return $query->where('apellidos', $request->input('apellidos'));
                }),
            ],
            'apellidos' => [
                'required',
                'string',
                'max:150',
            ],
            'nacionalidad' => [
                'nullable',
                'string',
                'max:60',
            ],
            'fecha_nacimiento' => [
                'nullable',
                'date',
                'before:today',
            ],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique' => 'Ya existe un autor con ese nombre y apellidos.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser un texto válido.',
            'apellidos.max' => 'Los apellidos no pueden superar los 150 caracteres.',
            'nacionalidad.string' => 'La nacionalidad debe ser un texto válido.',
            'nacionalidad.max' => 'La nacionalidad no puede superar los 60 caracteres.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        try {
            Autor::create($validated);

            return redirect()
                ->route('autor.index')
                ->with('success', 'Autor guardado correctamente.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Error de base de datos al guardar el autor.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Error inesperado al guardar el autor.');
        }
    }
}