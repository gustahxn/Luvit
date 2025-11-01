<?php

namespace App\Http\Controllers;

use App\Services\RawgService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Stichoza\GoogleTranslate\GoogleTranslate;

class GamesController extends Controller
{
    protected $rawg;

    public function __construct(RawgService $rawg)
    {
        $this->rawg = $rawg;
    }

    public function index()
    {
        $games = $this->rawg->getPopularGames();
        return view('games.index', [
            'games' => $games['results'] ?? []
        ]);
    }

    public function show($id)
    {
        $game = Cache::remember("game_{$id}_pt", 3600, function () use ($id) {
            $game = $this->rawg->getGameDetails($id);
            
            // traduzir descrição
            if (!empty($game['description_raw'])) {
                try {
                    $tr = new GoogleTranslate('pt');
                    $game['description_raw'] = $tr->translate($game['description_raw']);
                } catch (\Exception $e) {

                }
            }

            if (!empty($game['tags'])) {
                try {
                    $tr = new GoogleTranslate('pt');
                    foreach ($game['tags'] as &$tag) {
                        $translatedName = $tr->translate($tag['name']);
                        $tag['name'] = ucwords(strtolower($translatedName));
                    }
                } catch (\Exception $e) {

                }
            }

            if (!empty($game['genres'])) {
                try {
                    $tr = new GoogleTranslate('pt');
                    foreach ($game['genres'] as &$genre) {
                        $translatedName = $tr->translate($genre['name']);
                        $genre['name'] = ucwords(strtolower($translatedName));
                    }
                } catch (\Exception $e) {

                }
            }
            
            return $game;
        });

        return view('games.show', [
            'game' => $game
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query') ?? $request->input('q');
        $results = $this->rawg->searchGames($query);

        return view('games.search', [
            'results' => $results['results'] ?? [],
            'query' => $query,
        ]);
    }
}