@extends('layouts.master')

@section('title', 'Lista de artículos')

@section('sidebar')
    <strong>Usuario:</strong> {{ $username }} (ID: {{ $id }})
@endsection

@section('content')
    <h2>Artículos de {{ $username }}</h2>

    @if (count($articles) > 0)
        <ul>
            @foreach ($articles as $titulo)
                <li>{{ $titulo }}</li>
            @endforeach
        </ul>
    @else
        <p>No existen artículos.</p>
    @endif
@endsection
