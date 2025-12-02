<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    // Mostrar todos los artículos
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }


  // Mostrar formulario de creación
    public function create()
    {
        return view('articles.create');
    }

    // Mostrar un artículo por ID
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }

  

    // Guardar artículo nuevo
    public function store(Request $request)
    {
        // Validación
        $request->validate([
            'title' => 'required|min:3|max:255',
            'body'  => 'required|min:5',
            'date'  => 'required|date',
        ]);

        // Crear artículo
        $article = new Article();
        $article->title   = $request->title;
        $article->body    = $request->body;
        $article->date    = $request->date;
        $article->user_id = 1;  // usuario fijo por ahora

        $article->save();

        // Redirigir con mensaje
        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo creado correctamente.');
    }
    public function destroy($id)
    {
        // Buscar artículo
        $article = Article::find($id);

        if (!$article) {
            return redirect()
                ->route('articles.index')
                ->with('error', 'El artículo no existe.');
        }

        // Eliminar artículo
        $article->delete();

        // Redirigir con mensaje de éxito
        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo borrado correctamente.');
    }
    public function test()
    {
        $articles = Article::all();
        return view('articles.test', compact('articles'));
    }
}