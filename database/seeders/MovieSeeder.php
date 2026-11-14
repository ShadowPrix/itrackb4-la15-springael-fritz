<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movie;
use App\Models\Genre;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $action = Genre::create(['name' => 'Action']);
        $comedy = Genre::create(['name' => 'Comedy']);
        $drama = Genre::create(['name' => 'Drama']);

        Movie::create(['title' => 'Spiderman', 'genre_id' => $action->id, 'rating' => 9.1, 'year' => 2002, 'is_available' => true]);
        Movie::create(['title' => 'Gagamboy', 'genre_id' => $comedy->id, 'rating' => 8.5, 'year' => 2010, 'is_available' => true]);
        Movie::create(['title' => 'Harry Potter', 'genre_id' => $drama->id, 'rating' => 9.7, 'year' => 2001, 'is_available' => false]);
        Movie::create(['title' => 'Grown Ups', 'genre_id' => $comedy->id, 'rating' => 8.6, 'year' => 2010, 'is_available' => true]);
        Movie::create(['title' => 'Grown Ups 2', 'genre_id' => $comedy->id, 'rating' => 8.9, 'year' => 2014, 'is_available' => true]);
        Movie::create(['title' => 'Interstellar', 'genre_id' => $drama->id, 'rating' => 9.3, 'year' => 2014, 'is_available' => true]);
        Movie::create(['title' => 'Avengers: Endgame', 'genre_id' => $action->id, 'rating' => 9.0, 'year' => 2019, 'is_available' => true]);
        Movie::create(['title' => 'Black Clover', 'genre_id' => $action->id, 'rating' => 8.5, 'year' => 2026, 'is_available' => true]);

        // 12 more movies (total: 20)
        Movie::create(['title' => 'The Dark Knight', 'genre_id' => $action->id, 'rating' => 9.0, 'year' => 2008, 'is_available' => true]);
        Movie::create(['title' => 'Mad Max: Fury Road', 'genre_id' => $action->id, 'rating' => 8.1, 'year' => 2015, 'is_available' => true]);
        Movie::create(['title' => 'John Wick', 'genre_id' => $action->id, 'rating' => 7.4, 'year' => 2014, 'is_available' => false]);
        Movie::create(['title' => 'Inception', 'genre_id' => $action->id, 'rating' => 8.8, 'year' => 2010, 'is_available' => true]);
        Movie::create(['title' => 'Superbad', 'genre_id' => $comedy->id, 'rating' => 7.6, 'year' => 2007, 'is_available' => true]);
        Movie::create(['title' => 'The Hangover', 'genre_id' => $comedy->id, 'rating' => 7.7, 'year' => 2009, 'is_available' => true]);
        Movie::create(['title' => 'Home Alone', 'genre_id' => $comedy->id, 'rating' => 7.7, 'year' => 1990, 'is_available' => false]);
        Movie::create(['title' => 'Forrest Gump', 'genre_id' => $drama->id, 'rating' => 8.8, 'year' => 1994, 'is_available' => true]);
        Movie::create(['title' => 'The Shawshank Redemption', 'genre_id' => $drama->id, 'rating' => 9.3, 'year' => 1994, 'is_available' => true]);
        Movie::create(['title' => 'Parasite', 'genre_id' => $drama->id, 'rating' => 8.5, 'year' => 2019, 'is_available' => true]);
        Movie::create(['title' => 'Joker', 'genre_id' => $drama->id, 'rating' => 8.4, 'year' => 2019, 'is_available' => true]);
        Movie::create(['title' => 'The Pursuit of Happyness', 'genre_id' => $drama->id, 'rating' => 8.0, 'year' => 2006, 'is_available' => true]);
    }
}