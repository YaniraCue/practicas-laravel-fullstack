<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticlesController extends Controller
{
    // Proteger TODAS las rutas excepto show (si lo quieres público, aunque en P10 debería ir protegido también)
    public function __construct()
    {
        $this->middleware('auth')->except(['show']);
    }


    //  Mostrar SOLO artículos del usuario autenticado
    public function index()
    {
        $articles = Article::where('user_id', Auth::id())
                            ->orderBy('date', 'desc')
                            ->get();

        return view('articles.index', compact('articles'));
    }


    //  Mostrar formulario de creación (reutiliza la misma vista que edición)
    public function create()
    {
        $article = new Article(); // objeto vacío para el formulario
        return view('articles.form', compact('article'));
    }


    //  Mostrar un artículo por ID — pero solo si pertenece al usuario
    public function show($id)
    {
        $article = Article::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        return view('articles.show', compact('article'));
    }


    //  Guardar artículo nuevo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'body'  => 'required|min:5',
            'date'  => 'required|date',
        ]);

        Article::create([
            'title' => $request->title,
            'body'  => $request->body,
            'date'  => $request->date,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo creado correctamente.');
    }


    //  EDITAR — solo si el artículo pertenece al usuario
    public function edit($id)
    {
        $article = Article::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        return view('articles.form', compact('article'));
    }


    //  ACTUALIZAR — solo si pertenece al usuario
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'body'  => 'required|min:5',
            'date'  => 'required|date',
        ]);

        $article = Article::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        $article->update([
            'title' => $request->title,
            'body'  => $request->body,
            'date'  => $request->date,
        ]);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo actualizado correctamente.');
    }


    //  BORRAR — solo si pertenece al usuario
    public function destroy($id)
    {
        $article = Article::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Artículo borrado correctamente.');
    }


    //  Vista de pruebas
    public function test()
    {
        $articles = Article::all();
        return view('articles.test', compact('articles'));
    }
}
