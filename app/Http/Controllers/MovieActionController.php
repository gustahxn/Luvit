<?php

namespace App\Http\Controllers;

use App\Services\MovieService;
use App\Services\LikeService;
use App\Services\ReviewService;
use App\Services\WatchlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieActionController extends Controller
{
    public function __construct(
        private MovieService     $movies,
        private LikeService      $likes,
        private ReviewService    $reviews,
        private WatchlistService $watchlists
    ) {}

    
    /**
     * Toggle de Like (form ou AJAX).
     */
    public function toggleLike(Request $request, int $tmdbId)
    {
        if (!Auth::check()) {
            return $request->wantsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $movie  = $this->movies->createOrUpdateMovie($tmdbId);
        $result = $this->likes->toggle($movie, Auth::id());

        return $request->wantsJson()
            ? response()->json($result)
            : back()->with('success', $result['liked'] ? 'Like adicionado' : 'Like removido');
    }

    /**
     * Cria Review (form) — com validação simples inline.
     */
    public function review(Request $request, int $tmdbId)
    {


        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $movie = $this->movies->createOrUpdateMovie($tmdbId);

        $data = $request->validate([
            'review' => 'required|string|max:1000',
            'rating' => 'nullable|integer|between:1,5'
        ]);

        $this->reviews->add($movie, Auth::id(), $data['review'], $data['rating'] ?? null);

        return redirect()->back()->with('success', 'Comentário adicionado com sucesso!');
    }

    /**
     * Toggle de Watchlist (form ou AJAX).
     */
    public function toggleWatchlist(Request $request, int $tmdbId)
    {
        if (!Auth::check()) {
            return $request->wantsJson()
                ? response()->json(['error' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        $movie  = $this->movies->createOrUpdateMovie($tmdbId);
        $result = $this->watchlists->toggle($movie, Auth::id());

        return $request->wantsJson()
            ? response()->json($result)
            : back()->with('success', $result['added'] ? 'Adicionado à watchlist' : 'Removido da watchlist');
    }
}
