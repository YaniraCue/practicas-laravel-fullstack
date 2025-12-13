@extends('layouts.master')

@section('title', 'Lista de Artículos')

@section('content')

<div class="container mt-4">

    {{-- MENÚ SUPERIOR --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        @auth
            <div>
                <strong>Bienvenido, {{ auth()->user()->username ?? auth()->user()->name }} 👋</strong>
            </div>
        @else
            <div>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn btn-secondary btn-sm">Registrarse</a>
            </div>
        @endauth
    </div>


    {{-- TÍTULO --}}
    <h1 class="mb-3">Mis Artículos</h1>


    {{-- MENSAJES DE ÉXITO / ERROR --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif


    {{-- BOTÓN NUEVO ARTÍCULO --}}
    @auth
        <a href="{{ route('articles.create') }}" class="btn btn-success mb-3">
            ➕ Nuevo artículo
        </a>
    @endauth


    {{-- LISTADO --}}
    @if ($articles->isEmpty())
        <p>No hay artículos disponibles.</p>
    @else

        <ul class="list-group">
            @foreach ($articles as $article)
                <li class="list-group-item d-flex justify-content-between align-items-center">

                    <div>
                        <a href="{{ route('articles.show', $article->id) }}" class="fw-bold">
                            {{ $article->title }}
                        </a>
                        <br>
                        <small class="text-muted">
                            Publicado: {{ $article->created_at ? $article->created_at->format('d/m/Y') : 'Fecha no disponible' }}
                        </small>
                    </div>


                    {{-- ACCIONES: SOLO SI ES DEL USUARIO AUTENTICADO --}}
                    <div>
                        @auth
                            @if ($article->user_id === auth()->id())
                                
                                {{-- BOTÓN EDITAR --}}
                                <a href="{{ route('articles.edit', $article->id) }}" 
                                    class="btn btn-warning btn-sm me-2">
                                    ✏️ Editar
                                </a>

                                {{-- BOTÓN ELIMINAR --}}
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('¿Seguro que quieres borrar este artículo?')"
                                            class="btn btn-danger btn-sm">
                                        🗑 Eliminar
                                    </button>
                                </form>

                            @endif
                        @endauth
                    </div>

                </li>
            @endforeach
        </ul>

    @endif

</div>

@endsection
