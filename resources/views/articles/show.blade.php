@extends('layouts.master')

@section('title', $article->title)

@section('content')

<div class="container mt-4">

    {{-- Título --}}
    <h2 class="mb-3">{{ $article->title }}</h2>

    {{-- Datos del artículo --}}
    <p><strong>Autor:</strong> {{ $article->user->name ?? 'Autor desconocido' }}</p>

    <p><strong>Publicado:</strong>
        {{ $article->created_at ? $article->created_at->format('d/m/Y') : 'Fecha no disponible' }}
    </p>

    <hr>

    {{-- Contenido --}}
    <p class="mt-3" style="font-size: 18px;">
        {{ $article->body ?? 'Contenido no disponible' }}
    </p>

    <hr>

    {{-- BOTONES DE ACCIÓN --}}
    <div class="mt-4 d-flex justify-content-between">

        {{-- Volver --}}
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">
            ⬅️ Volver a la lista
        </a>

        <div>
            {{-- SOLO EL DUEÑO PUEDE EDITAR/ELIMINAR --}}
            @auth
                @if ($article->user_id === auth()->id())

                    {{-- Editar --}}
                    <a href="{{ route('articles.edit', $article->id) }}" 
                       class="btn btn-warning me-2">
                        ✏️ Editar
                    </a>

                    {{-- Eliminar --}}
                    <form action="{{ route('articles.destroy', $article->id) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger"
                                onclick="return confirm('¿Seguro que quieres borrar este artículo?')">
                            🗑 Eliminar
                        </button>
                    </form>
                @endif
            @endauth
        </div>

    </div>

</div>

@endsection
