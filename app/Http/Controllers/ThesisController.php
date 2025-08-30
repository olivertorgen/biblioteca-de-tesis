<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ThesisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Esta función podría mostrar una lista de todas las tesis.
        // Por ahora, podrías dejarla vacía o redirigir a la página principal.
        return view('landing_page'); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista del formulario para subir una tesis.
        return view('theses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos del formulario
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'keywords' => 'nullable|string',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'file' => 'required|file|mimes:pdf|max:102400', // Máx 100MB
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Máx 2MB
        ]);

        // 2. Guardar los archivos en el almacenamiento público
        $filePath = $request->file('file')->store('theses', 'public');
        $coverImagePath = $request->file('cover_image')->store('covers', 'public');

        // 3. Crear el registro en la base de datos
        $thesis = new Thesis();
        $thesis->title = $request->input('title');
        $thesis->author = $request->input('author');
        $thesis->keywords = $request->input('keywords');
        $thesis->publication_year = $request->input('publication_year');
        $thesis->file_path = $filePath;
        $thesis->cover_image_path = $coverImagePath;
        // Asignamos el ID del usuario actual, si estás usando autenticación
        // $thesis->user_id = Auth::id(); // Si implementamos un sistema de usuarios
        $thesis->save();

        // 4. Redirigir con un mensaje de éxito
        return redirect()->route('theses.index')->with('success', 'Tesis subida con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // ...
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // ...
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // ...
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // ...
    }
}