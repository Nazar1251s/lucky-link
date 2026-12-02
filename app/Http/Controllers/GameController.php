<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Services\LuckyGame;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GameController extends Controller
{
    private const int HISTORY_SIZE = 3;

    public function play(Link $link, LuckyGame $game): RedirectResponse
    {
        return redirect()
            ->route('link.show', $link)
            ->with('result', $game->play($link->user)->only(['number', 'is_win', 'amount']));
    }

    public function history(Link $link): View
    {
        return view('link', [
            'link' => $link,
            'history' => $link->user->gameResults()->latest('id')->limit(self::HISTORY_SIZE)->get(),
        ]);
    }
}
