<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'table_users';

    protected $fillable = [
        'name',
        'arroba',
        'email',
        'password',
        'profile_picture',
        'bio'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function likedMovies()
    {
        return $this->belongsToMany(Movie::class, 'table_likes', 'user_id', 'movie_id')->withTimestamps();
    }

    public function watchlistMovies()
    {
        return $this->belongsToMany(Movie::class, 'table_watchlist', 'user_id', 'movie_id')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    public function gameReviews()
    {
        return $this->hasMany(Review::class, 'game_id'); // acho que ta errado (?)
    }

    public function likedGames()
    {
        return $this->belongsToMany(Game::class, 'table_likes', 'user_id', 'game_id')->withTimestamps();
    }
    
    public function watchlistGames()
    {
        return $this->belongsToMany(Game::class, 'table_watchlist', 'user_id', 'game_id')->withTimestamps();
    }
    public function getRouteKeyName()
    {
        return 'arroba';
    }
}