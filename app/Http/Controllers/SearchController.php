<?php

namespace App\Http\Controllers;

use App\Services\TmdbClient;
use App\Services\RawgService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    protected $tmdb;
    protected $rawg;

    public function __construct(TmdbClient $tmdb, RawgService $rawg)
    {
        $this->tmdb = $tmdb;
        $this->rawg = $rawg;
    }

    /**
     * Busca unificada: filmes (TMDB) + jogos (RAWG)
     * Retorna JSON para o autocomplete da navbar
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([]);
        }

        // Busca filmes e jogos
        $movies = $this->searchMovies($query);
        $games = $this->searchGames($query);

        // Mescla e limita resultados
        $results = array_merge($movies, $games);
        
        // Limita a 8 resultados totais
        $results = array_slice($results, 0, 8);

        return response()->json($results);
    }

    /**
     * Busca filmes no TMDB
     */
    private function searchMovies($query)
    {
        try {
            $results = $this->tmdb->searchMovies($query);
            $movies = [];
            
            // Pega os gêneros uma vez só
            $allGenres = $this->tmdb->getGenres();
            $genreMap = [];
            foreach ($allGenres as $genre) {
                $genreMap[$genre['id']] = $genre['name'];
            }
            
            // Limita a 4 filmes
            $results = array_slice($results, 0, 4);
            
            foreach ($results as $movie) {
                // Mapeia gêneros
                $genres = [];
                if (!empty($movie['genre_ids'])) {
                    $count = 0;
                    foreach ($movie['genre_ids'] as $genreId) {
                        if ($count >= 2) break;
                        if (isset($genreMap[$genreId])) {
                            $genres[] = $genreMap[$genreId];
                            $count++;
                        }
                    }
                }

                $movies[] = [
                    'id' => $movie['id'],
                    'title' => isset($movie['title']) ? $movie['title'] : 'Sem título',
                    'poster_path' => !empty($movie['poster_path']) 
                        ? "https://image.tmdb.org/t/p/w185{$movie['poster_path']}" 
                        : null,
                    'release_date' => isset($movie['release_date']) ? $movie['release_date'] : null,
                    'vote_average' => isset($movie['vote_average']) ? $movie['vote_average'] : null,
                    'genre_ids' => $genres,
                    'type' => 'movie'
                ];
            }
            
            return $movies;
            
        } catch (\Exception $e) {
            Log::error('Erro ao buscar filmes: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca jogos no RAWG
     */
    private function searchGames($query)
    {
        try {
            $response = $this->rawg->searchGames($query);
            $results = isset($response['results']) ? $response['results'] : [];
            $games = [];
            
            // Limita a 4 jogos
            $results = array_slice($results, 0, 4);
            
            foreach ($results as $game) {
                // Extrai gêneros
                $genres = [];
                if (!empty($game['genres'])) {
                    $count = 0;
                    foreach ($game['genres'] as $genre) {
                        if ($count >= 2) break;
                        $genres[] = $genre['name'];
                        $count++;
                    }
                }

                $games[] = [
                    'id' => $game['id'],
                    'title' => isset($game['name']) ? $game['name'] : 'Sem título',
                    'poster_path' => isset($game['background_image']) ? $game['background_image'] : null,
                    'release_date' => isset($game['released']) ? $game['released'] : null,
                    'vote_average' => isset($game['rating']) ? $game['rating'] : null,
                    'genre_ids' => $genres,
                    'type' => 'game'
                ];
            }
            
            return $games;
            
        } catch (\Exception $e) {
            Log::error('Erro ao buscar jogos: ' . $e->getMessage());
            return [];
        }
    }
}