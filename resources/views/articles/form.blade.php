@extends('layouts.master')

@section('title', $article->exists ? 'Editar artículo' : 'Nuevo artículo')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4 text-center">
        {{ $article->exists ? 'Editar artículo' : 'Crear nuevo artículo' }}
    </h2>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups...</strong> Revisa los siguientes errores:
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Formulario --}}
    <form 
        action="{{ $article->exists 
            ? route('articles.update', $article->id) 
            : route('articles.store') 
        }}" 
        method="POST" 
        class="p-4 shadow rounded bg-white"
        style="max-width: 700px; margin: 0 auto;"
    >
        @csrf

        {{-- Si es edición, cambiar método a PUT --}}
        @if($article->exists)
            @method('PUT')
        @endif


        {{-- TÍTULO --}}
        <div class="mb-3">
            <label for="title" class="form-label fw-bold">Título</label>
            <input 
                type="text" 
                id="title"
                name="title" 
                class="form-control"
                value="{{ old('title', $article->title) }}"
                required
            >
        </div>

        {{-- CONTENIDO --}}
        <div class="mb-3">
            <label for="body" class="form-label fw-bold">Contenido</label>
            <textarea 
                id="body"
                name="body" 
                rows="5" 
                class="form-control"
                required
            >{{ old('body', $article->body) }}</textarea>
        </div>


        {{-- FECHA --}}
        <div class="mb-3">
            <label for="date" class="form-label fw-bold">Fecha</label>
            <input 
                type="date" 
                id="date"
                name="date" 
                class="form-control"
                value="{{ old('date', $article->date ? $article->date : '') }}"
                required
            >
        </div>


        {{-- BOTONES --}}
        <div class="d-flex justify-content-between mt-4">

            <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                Volver
            </a>

            <button type="submit" class="btn btn-primary">
                {{ $article->exists ? 'Guardar cambios' : 'Crear artículo' }}
            </button>

        </div>

    </form>

</div>

@endsection

