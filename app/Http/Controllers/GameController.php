<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    // Datos estáticos simulando una base de datos
    private $games = [
        [
            'id' => 1,
            'title' => 'Super Mario Bros.',
            'description' => 'Un clásico juego de plataformas de Nintendo.',
            'image' => 'super-mario-bros.jpg',
            'year' => 1985,
            'genre' => 'Plataformas',
            'developer' => 'Nintendo',
        ],
        [
            'id' => 2,
            'title' => 'The Legend of Zelda',
            'description' => 'Aventura y exploración en el reino de Hyrule.',
            'image' => 'zelda.jpg',
            'year' => 1986,
            'genre' => 'Aventura',
            'developer' => 'Nintendo',
        ],
        [
            'id' => 3,
            'title' => 'Sonic the Hedgehog',
            'description' => 'El erizo azul más rápido del mundo.',
            'image' => 'sonic.jpg',
            'year' => 1991,
            'genre' => 'Plataformas',
            'developer' => 'Sega',
        ],
        [
            'id' => 4,
            'title' => 'Street Fighter II',
            'description' => 'El juego de peleas que revolucionó los arcades.',
            'image' => 'street-fighter-ii.jpg',
            'year' => 1991,
            'genre' => 'Lucha',
            'developer' => 'Capcom',
        ],
        [
            'id' => 5,
            'title' => 'Pac-Man',
            'description' => 'Come todas las bolitas y escapa de los fantasmas.',
            'image' => 'pacman.jpg',
            'year' => 1980,
            'genre' => 'Arcade',
            'developer' => 'Namco',
        ],
    ];

    // Muestra la lista de juegos
    public function index()
    {
        return view('games.index', ['games' => $this->games]);
    }

    // Muestra el detalle de un juego
    public function show($id)
    {
        $game = collect($this->games)->firstWhere('id', $id);
        if (!$game) {
            abort(404);
        }
        return view('games.show', ['game' => $game]);
    }
}
