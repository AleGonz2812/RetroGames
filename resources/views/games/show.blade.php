@extends('layout')

@section('content')
    <a href="{{ route('games.index') }}" style="color: #007bff;">&larr; Volver a la lista</a>
    <div style="display: flex; gap: 2rem; margin-top: 2rem;">
        <img src="{{ asset('images/' . $game['image']) }}" alt="{{ $game['title'] }}" style="width: 300px; height: 200px; object-fit: cover; border-radius: 8px;">
        <div>
            <h2>{{ $game['title'] }}</h2>
            <p><strong>Descripción:</strong> {{ $game['description'] }}</p>
            <p><strong>Año:</strong> {{ $game['year'] }}</p>
            <p><strong>Género:</strong> {{ $game['genre'] }}</p>
            <p><strong>Desarrollador:</strong> {{ $game['developer'] }}</p>
        </div>
    </div>
@endsection
