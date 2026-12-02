<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class WishlistController extends Controller
{
    public function store(Request $request, Game $game)
    {
        $request->user()
            ->wishlist()
            ->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }
}