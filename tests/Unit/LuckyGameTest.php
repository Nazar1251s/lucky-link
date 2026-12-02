<?php

namespace Tests\Unit;

use App\Services\LuckyGame;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LuckyGameTest extends TestCase
{
    #[DataProvider('prizes')]
    public function test_prize(int $number, float $expected): void
    {
        $this->assertSame($expected, LuckyGame::prize($number));
    }

    public static function prizes(): array
    {
        return [
            'odd number loses' => [999, 0.0],
            '≤ 300 gives 10%' => [300, 30.0],
            '> 300 gives 30%' => [302, 90.6],
            '> 600 gives 50%' => [602, 301.0],
            '> 900 gives 70%' => [1000, 700.0],
        ];
    }
}
