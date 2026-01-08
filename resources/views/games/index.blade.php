@extends('layout')

@section('content')
    <h2>Lista de Videojuegos</h2>
    <div style="display: flex; flex-wrap: wrap; gap: 2rem;">
        @foreach($games as $game)
            <div style="border: 1px solid #ccc; border-radius: 8px; width: 220px; padding: 1rem; background: #fafafa;">
                <img src="{{ asset('images/' . $game['image']) }}" alt="{{ $game['title'] }}" style="width: 100%; height: 140px; object-fit: cover; border-radius: 4px;">
                <h3>{{ $game['title'] }}</h3>
                <p><strong>Año:</strong> {{ $game['year'] }}</p>
                <p><strong>Género:</strong> {{ $game['genre'] }}</p>
                <a href="{{ route('games.show', $game['id']) }}" style="color: #007bff;">Ver detalle</a>
            </div>
        @endforeach
    </div>
@endsection
