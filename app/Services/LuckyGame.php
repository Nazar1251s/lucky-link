<?php

namespace App\Services;

use App\Models\GameResult;
use App\Models\User;

final class LuckyGame
{
    public function play(User $user): GameResult
    {
        $number = random_int(1, 1000);

        return $user->gameResults()->create([
            'number' => $number,
            'is_win' => self::isWin($number),
            'amount' => self::prize($number),
        ]);
    }

    public static function isWin(int $number): bool
    {
        return $number % 2 === 0;
    }

    public static function prize(int $number): float
    {
        if (! self::isWin($number)) {
            return 0.0;
        }

        $percent = match (true) {
            $number > 900 => 70,
            $number > 600 => 50,
            $number > 300 => 30,
            default => 10,
        };

        return round($number * $percent / 100, 2);
    }
}
