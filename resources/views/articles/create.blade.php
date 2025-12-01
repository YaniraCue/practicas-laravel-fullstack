@extends('layouts.master')

@section('title', 'Nuevo Artículo')

@section('content')
    <h2>Crear nuevo artículo</h2>

    {{-- Errores de validación --}}
    @if ($errors->any())
        <div style="background:#ffe5e5; padding:10px; border-left:4px solid red; margin-bottom:15px;">
            <strong style="color:red;">Corrige los errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color:red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="title">Título:</label><br>
            <input type="text" name="title" value="{{ old('title') }}" style="width: 100%;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="body">Contenido:</label><br>
            <textarea name="body" rows="5" style="width: 100%;">{{ old('body') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="date">Fecha:</label><br>
            <input type="date" name="date" value="{{ old('date') }}">
        </div>

        <button type="submit">Guardar artículo</button>
    </form>
@endsection
