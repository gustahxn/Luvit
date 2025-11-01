<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Psr\Log\LoggerInterface;
use Illuminate\Http\Client\RequestException;

/**
 * Serviço responsável por falar com a API do TMDB.
 * - Centraliza cache
 * - Centraliza retry/timeout
 * - Retorna arrays (decouple do framework HTTP)
 */
class TmdbClient
{
    private string $base = 'https://api.themoviedb.org/3';
    private array $baseQuery;
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        // recebe logger do container (facilita debug/observability)
        $this->logger = $logger;

        $this->baseQuery = [
            'api_key'  => config('services.tmdb.key'),
            'language' => config('services.tmdb.lang', 'pt-BR'),
        ];
    }

    /**
     * Helper genérico para GETs ao TMDB com cache e tratamento de erro.
     *
     * @param string $path Ex: '/movie/123'
     * @param array  $query Query params extras
     * @param \DateTime|int|null $ttl CacheTTL (default 1 hora)
     * @return array Retorna array decodificado do JSON; vazio em erros.
     */
    private function get(string $path, array $query = [], $ttl = null): array
    {
        $merged = array_merge($this->baseQuery, $query);
        $cacheKey = 'tmdb:get:' . md5($path . ':' . http_build_query($merged));
        $ttl = $ttl ?? now()->addHour();

        try {
            return Cache::remember($cacheKey, $ttl, function () use ($path, $merged) {
                // Timeouts e retry razoáveis
                $response = Http::baseUrl($this->base)
                    ->timeout(5)    // evita travar requests longos
                    ->retry(2, 200) // retenta pequenas falhas
                    ->get($path, $merged);

                // lança exceção em 4xx/5xx
                $response->throw();

                return $response->json() ?? [];
            });
        } catch (RequestException $e) {
            // Loga a falha e retorna array vazio (degradacao graciosa)
            $this->logger->warning("TMDB GET failed: {$path} - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Detalhes de filme com append padrão (videos,credits).
     * Cache com TTL maior (detalhes mudam raramente).
     */
    public function movieDetails(int|string $tmdbId, array $append = null): array
    {
        $append = $append ?? explode(',', (string)config('services.tmdb.append', 'videos,credits'));
        $appendStr = implode(',', $append);

        // TTL maior: 1 dia
        return $this->get("/movie/{$tmdbId}", ['append_to_response' => $appendStr], now()->addDay());
    }

    /**
     * Busca por texto (retorna array de results).
     */
    public function searchMovies(string $query, int $page = 1): array
    {
        $res = Http::baseUrl($this->base)
            ->retry(2, 200)
            ->get('/search/movie', array_merge($this->baseQuery, [
                'query' => $query,
                'page'  => $page
            ]));

        $res->throw();

        return $res->json()['results'] ?? [];
    }

    /**
     * Filmes populares (usa helper get para cache)
     */
    public function popular(int $page = 1): array
    {
        return $this->get('/movie/popular', ['page' => $page]);
    }

    /**
     * Discover por gênero.
     */
    public function discoverByGenre(int|string $genreId, int $page = 1): array
    {
        return $this->get('/discover/movie', [
            'with_genres' => $genreId,
            'sort_by'     => 'popularity.desc',
            'page'        => $page,
        ]);
    }

    /**
     * Lista de gêneros (retorna array de objetos [id,name])
     */
    public function getGenres(): array
    {
        return $this->get('/genre/movie/list')['genres'] ?? [];
    }

    /**
     * Retorna o gênero "principal" (nome) a partir de um array de genre ids.
     * Permite passar uma lista de gêneros a ignorar (por nome) — ex: ['Faroeste'].
     */
    public function getMainGenre(array $genreIds, array $ignoreGenres = []): ?string
    {
        if (empty($genreIds)) return null;

        $genres = $this->getGenres();
        $genresMap = collect($genres)->pluck('name', 'id')->toArray();

        foreach ($genreIds as $gid) {
            if (isset($genresMap[$gid]) && !in_array($genresMap[$gid], $ignoreGenres, true)) {
                return $genresMap[$gid];
            }
        }
        return null;
    }
}
