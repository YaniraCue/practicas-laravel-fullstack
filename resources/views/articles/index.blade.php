@extends('layouts.master')

@section('title', 'Lista de Artículos')

@section('content')
    <h1>Lista de Artículos</h1>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <p style="color: green; font-weight: bold;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Mensaje de error --}}
    @if (session('error'))
        <p style="color: red; font-weight: bold;">
            {{ session('error') }}
        </p>
    @endif

    {{-- Enlace para crear artículo --}}
    <p>
        <a href="{{ route('articles.create') }}" style="font-size: 18px; color: blue;">
            ➕ Nuevo artículo
        </a>
    </p>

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

                    {{-- BOTÓN ELIMINAR --}}
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline-block; margin-left:10px;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('¿Seguro que quieres borrar este artículo?')"
                            style="color:red;">
                            🗑 Eliminar
                        </button>
                    </form>

                </li>
            @endforeach
        </ul>
    @endif
@endsection
