<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

class LikeService
{
    public function toggle($item, int $userId): array
    {
        // vê se é um filme ou um jogo
        $isMovie = $item instanceof Movie;
        $table = $isMovie ? 'table_likes' : 'table_game_likes';
        $foreignKey = $isMovie ? 'movie_id' : 'game_id';

        // checa se já tem like
        $existing = DB::table($table)
            ->where($foreignKey, $item->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            // se já tiver, remove
            DB::table($table)
                ->where($foreignKey, $item->id)
                ->where('user_id', $userId)
                ->delete();

            return ['liked' => false];
        } else {
            // se não tiver, adiciona
            DB::table($table)->insert([
                'user_id'   => $userId,
                $foreignKey => $item->id,
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);

            return ['liked' => true];
        }
    }

    public function exists($item, int $userId): bool
    {
        // checa se o like existe
        $isMovie = $item instanceof Movie;
        $table = $isMovie ? 'table_likes' : 'table_game_likes';
        $foreignKey = $isMovie ? 'movie_id' : 'game_id';

        return DB::table($table)
            ->where($foreignKey, $item->id)
            ->where('user_id', $userId)
            ->exists();
    }

    public function count($item): int
    {
        // conta quantos likes tem
        $isMovie = $item instanceof Movie;
        $table = $isMovie ? 'table_likes' : 'table_game_likes';
        $foreignKey = $isMovie ? 'movie_id' : 'game_id';

        return DB::table($table)
            ->where($foreignKey, $item->id)
            ->count();
    }
}
