<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;

class ArticlesController extends Controller
{
    public function test()
{
    // $articles = Article::all(); // Todos
    

    $article = Article::find(1); 
    // if (($articles==null)) {
    //     return "Artículo no encontrado.";
    // }

    // dd($articles);
    return view ("articles.show", compact('article'));// Uno por id
    // $oneArticleFail = Article::findOrFail(9999); // Fallaría

    $filtered = Article::where('id', '>', 1)->get();

    $limited = Article::where('id', '>', 1)->take(1)->get();

    $maxId = Article::max('id');

    
}

        public function index()
        {
            // Recuperar todos los artículos
            $articles = Article::all();

            // Pasarlos a la vista
            return view('articles.index', compact('articles'));
        }

        public function show($id)
        {
            // Buscar artículo por su id
            $article = Article::findOrFail($id);

            // Pasarlo a la vista
            return view('articles.show', compact('article'));
        }
        public function create()
        {
            return view('articles.create');
        }
        public function store(Request $request)
        {
        // 1. Validación
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'body'  => 'required|min:5',
            'date'  => 'required|date'
        ]);

        // 2. Guardar nuevo artículo
        $article = new Article();
        $article->title = $validated['title'];
        $article->body  = $validated['body'];
        $article->date  = $validated['date'];
        $article->user_id = 1; // fijo por ahora
        $article->save();

        // 3. Redirección con mensaje
        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo creado correctamente.');
        }

}
