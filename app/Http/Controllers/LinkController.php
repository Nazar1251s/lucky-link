<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function show(Link $link): View
    {
        return view('link', ['link' => $link]);
    }

    public function regenerate(Link $link): RedirectResponse
    {
        $newLink = DB::transaction(function () use ($link) {
            $link->deactivate();

            return Link::issueFor($link->user);
        });

        return redirect()->route('link.show', $newLink);
    }

    public function deactivate(Link $link): RedirectResponse
    {
        $link->deactivate();

        return redirect()->route('register')->with('status', 'Link deactivated.');
    }
}
