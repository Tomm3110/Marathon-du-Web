<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function profile() {
        $user = Auth::user();
        $mesSuivis = $user->suivis()->withCount('suiveurs')->get();
        $mesBrouillons = $user->mesArticles()->where('en_ligne', false)->get();
        $mesLikes = $user->likes();

        return view('user.profile', compact('user', 'mesSuivis', 'mesBrouillons', 'mesLikes'));
    }
}
