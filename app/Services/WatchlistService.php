<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

class WatchlistService
{
    public function toggle($item, int $userId): array
    {
        // decide se é filme ou jogo
        $isMovie = $item instanceof Movie;
        $table = $isMovie ? 'table_watchlist' : 'table_game_watchlist';
        $foreignKey = $isMovie ? 'movie_id' : 'game_id';

        // verifica se já tá na watchlist
        $exists = DB::table($table)
            ->where('user_id', $userId)
            ->where($foreignKey, $item->id)
            ->exists();

        if ($exists) {
            // se já tiver, remove
            DB::table($table)
                ->where('user_id', $userId)
                ->where($foreignKey, $item->id)
                ->delete();

            return ['added' => false];
        } else {
            // se não tiver, adiciona
            DB::table($table)->insert([
                'user_id'   => $userId,
                $foreignKey => $item->id,
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);

            return ['added' => true];
        }
    }

    public function exists($item, int $userId): bool
    {
        // checa se já tá na watchlist
        $isMovie = $item instanceof Movie;
        $table = $isMovie ? 'table_watchlist' : 'table_game_watchlist';
        $foreignKey = $isMovie ? 'movie_id' : 'game_id';

        return DB::table($table)
            ->where($foreignKey, $item->id)
            ->where('user_id', $userId)
            ->exists();
    }
}
