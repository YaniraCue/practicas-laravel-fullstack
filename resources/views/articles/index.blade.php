@extends('layouts.master')

@section('title', 'Lista de Artículos')

@section('content')
    <h1>Lista de Artículos</h1>

    @if ($articles->isEmpty())
        <p>No hay artículos disponibles.</p>
    @else
        <ul>
            @foreach ($articles as $article)
                <li>
                    <a href="{{ route('articles.show', $article->id) }}">
                        <strong>{{ $article->title }}</strong>
                    </a>
                    <br>
                    <small>
                        Publicado:
                        {{ $article->created_at ? $article->created_at->format('d/m/Y') : 'Fecha no disponible' }}
                    </small>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
