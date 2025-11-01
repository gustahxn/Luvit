<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Game;
use App\Models\Review;

class ReviewService
{
    public function add($item, int $userId, string $reviewText, ?int $rating = null): Review
    {
        // se for jogo, não cria review (seguindo o que vc disse)
        if ($item instanceof Game) {
            throw new \Exception('reviews são apenas para filmes.');
        }

        // se for filme, cria a review normal
        return Review::create([
            'user_id'  => $userId,
            'movie_id' => $item->id,
            'review'   => $reviewText,
            'rating'   => $rating,
        ]);
    }

    public function delete(int $reviewId, int $userId): bool
    {
        // deleta review do próprio usuário
        $review = Review::where('id', $reviewId)
            ->where('user_id', $userId)
            ->first();

        if (!$review) {
            return false;
        }

        return (bool) $review->delete();
    }

    public function getByMovie($movieId)
    {
        // pega todas as reviews de um filme
        return Review::where('movie_id', $movieId)
            ->with('user')
            ->latest()
            ->get();
    }
}
