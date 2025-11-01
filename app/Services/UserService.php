<?php

namespace App\Services;

use App\Models\User;
use App\Models\Comment; // Importe o modelo Comment
use Illuminate\Support\Collection;

class UserService
{
    private TmdbClient $tmdb;

    public function __construct(TmdbClient $tmdb)
    {
        $this->tmdb = $tmdb;
    }

    /**
     * Agrega todos os dados necessários para a página de perfil de um usuário.
     *
     * @param User $user
     * @return array
     */
    public function getProfileData(User $user): array
    {
        // 1. Busca os IDs dos filmes do banco de dados (REAL)
        $likedMovieIds = $user->likedMovies()->pluck('tmdb_id')->toArray();
        $watchlistMovieIds = $user->watchlistMovies()->pluck('tmdb_id')->toArray(); // Supondo que a relação se chame 'watchlistItems'

        // 2. Busca os detalhes dos filmes na API (eficiente, pois usa o TmdbClient com cache)
        $likedMovies = $this->fetchMoviesByTmdbIds($likedMovieIds);
        $watchlistMovies = $this->fetchMoviesByTmdbIds($watchlistMovieIds);

        // 3. Busca os comentários e seus filmes associados (REAL e EFICIENTE)
        $reviews = $this->getCommentsForUser($user);

        return [
            'likedMovies' => $likedMovies,
            'watchlistMovies' => $watchlistMovies,
            'reviews' => $reviews,
        ];
    }

    /**
     * Busca os comentários de um usuário e anexa os detalhes dos filmes do TMDB.
     *
     * @param User $user
     * @return Collection
     */
    public function getCommentsForUser(User $user): Collection
    {
        // Passo 1: Carrega os comentários e a relação 'movie' em uma única query.
        // O 'latest()' ordena os comentários do mais recente para o mais antigo.
        $reviews = $user->reviews()->with('movie')->latest()->get();

        // Se não houver comentários, retorna uma coleção vazia imediatamente.
        if ($reviews->isEmpty()) {
            return $reviews;
        }

        // Passo 2: Coleta todos os IDs de filmes TMDB dos comentários carregados.
        $movieTmdbIds = $reviews->pluck('movie.tmdb_id')->filter()->unique()->toArray();

        // Passo 3: Busca os detalhes de todos esses filmes de uma vez.
        $movieDetails = $this->fetchMoviesByTmdbIds($movieTmdbIds);

        // Cria um mapa (dicionário) para acesso rápido aos detalhes do filme pelo ID.
        $movieDetailsMap = collect($movieDetails)->keyBy('id');

        // Passo 4: Anexa os detalhes completos do filme a cada comentário.
        $reviews->each(function ($reviews) use ($movieDetailsMap) {
            if ($reviews->movie && isset($movieDetailsMap[$reviews->movie->tmdb_id])) {
                // Anexa o objeto de detalhes do filme ao comentário.
                // Isso substitui o objeto 'movie' parcial por um objeto completo.
                $reviews->movieDetails = $movieDetailsMap[$reviews->movie->tmdb_id];
            } else {
                // Caso de segurança: se o filme não for encontrado na API.
                $reviews->movieDetails = null;
            }
        });

        return $reviews;
    }

    /**
     * Função privada para buscar detalhes de múltiplos filmes pelo TMDB ID.
     *
     * @param array $tmdbIds
     * @return array
     */
    private function fetchMoviesByTmdbIds(array $tmdbIds): array
    {
        if (empty($tmdbIds)) {
            return [];
        }

        return collect($tmdbIds)
            ->map(fn ($id) => $this->tmdb->movieDetails($id))
            ->filter()
            ->all();
    }
}
