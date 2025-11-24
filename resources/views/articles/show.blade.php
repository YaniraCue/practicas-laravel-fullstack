@extends('layouts.master')

@section('title', $article->title)

@section('content')
    <h2>{{ $article->title }}</h2>

    <p><strong>Autor:</strong> {{ $article->user->name ?? 'Autor desconocido' }}</p>

    <p><strong>Publicado:</strong>
        {{ $article->created_at ? $article->created_at->format('d/m/Y') : 'Fecha no disponible' }}
    </p>

    <p><strong>Contenido:</strong></p>
    <p>{{ $article->body ?? 'Contenido no disponible' }}</p>

    <br>

    <a href="{{ url('/articles') }}">Volver a la lista</a>
@endsection
