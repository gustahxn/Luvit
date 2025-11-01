<?php

namespace App\Http\Controllers;

use App\Services\RawgService;
use App\Services\LikeService;
use App\Services\WatchlistService;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameActionController extends Controller
{
    public function __construct(
        private RawgService $rawg,
        private LikeService $likes,
        private WatchlistService $watchlists
    ) {}

    public function toggleLike(Request $request, int $rawgId)
    {
        // se o user não tiver logado
        if (!Auth::check()) {
            return $request->wantsJson()
                ? response()->json(['error' => 'não autorizado'], 401)
                : redirect()->route('login');
        }

        // busca o jogo na api e salva no banco se não existir
        $gameData = $this->rawg->getGameDetails($rawgId);

        $game = Game::firstOrCreate(
            ['rawg_id' => $rawgId],
            [
                'name' => $gameData['name'] ?? 'jogo sem nome',
                'slug' => $gameData['slug'] ?? null,
                'released' => $gameData['released'] ?? null,
                'background_image' => $gameData['background_image'] ?? null,
                'rating' => $gameData['rating'] ?? null,
                'metacritic' => $gameData['metacritic'] ?? null,
                'playtime' => $gameData['playtime'] ?? null,
                'description' => $gameData['description_raw'] ?? null,
            ]
        );

        $result = $this->likes->toggle($game, Auth::id());
        return $request->wantsJson()
            ? response()->json($result)
            : back()->with('success', $result['liked'] ? 'like adicionado' : 'like removido');
    }

    public function toggleWatchlist(Request $request, int $rawgId)
    {
        // se o user não tiver logado
        if (!Auth::check()) {
            return $request->wantsJson()
                ? response()->json(['error' => 'não autorizado'], 401)
                : redirect()->route('login');
        }

        // busca ou cria o jogo
        $gameData = $this->rawg->getGameDetails($rawgId);

        $game = Game::firstOrCreate(
            ['rawg_id' => $rawgId],
            [
                'name' => $gameData['name'] ?? 'jogo sem nome',
                'slug' => $gameData['slug'] ?? null,
                'released' => $gameData['released'] ?? null,
                'background_image' => $gameData['background_image'] ?? null,
                'rating' => $gameData['rating'] ?? null,
                'metacritic' => $gameData['metacritic'] ?? null,
                'playtime' => $gameData['playtime'] ?? null,
                'description' => $gameData['description_raw'] ?? null,
            ]
        );

        $result = $this->watchlists->toggle($game, Auth::id());
        return $request->wantsJson()
            ? response()->json($result)
            : back()->with('success', $result['added'] ? 'adicionado à lista' : 'removido da lista');
    }
}
