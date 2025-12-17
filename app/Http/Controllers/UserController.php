<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load('likes');

        $user->loadCount(['suiveurs', 'suivis']);

        $rythmesPreferes = $user->rythmesPreferes();

        $jeLeSuis = $user->estSuiviPar(Auth::user());

        return view('user.user', compact('user', 'rythmesPreferes', 'jeLeSuis'));
    }

    public function toggleFollow(User $user)
    {
        $currentUser = Auth::user();
        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Impossible de se suivre soi-même.');
        }
        $currentUser->suivis()->toggle($user->id);
        return back();
    }

    public function dashboard() {
        $user = Auth::user();
        $mesSuivis = $user->suivis()->withCount('suiveurs')->get();
        $mesBrouillons = $user->mesArticles()->where('en_ligne', false)->get();
        $mesLikes = $user->likes;
        $similarUsers = collect();
        $favoriteRythme = null;
        if ($mesLikes->isNotEmpty()) {
            $rythmeCounts = $mesLikes->pluck('rythme_id')->countBy();
            if ($rythmeCounts->isNotEmpty()) {
                $favRythmeId = $rythmeCounts->sortDesc()->keys()->first();
                $favoriteRythme = \App\Models\Rythme::find($favRythmeId);
                $similarUsers = User::where('id', '!=', $user->id)
                    ->whereHas('likes', function($query) use ($favRythmeId) {
                        $query->where('rythme_id', $favRythmeId);
                    })
                    ->inRandomOrder()
                    ->take(4)
                    ->get();
            }
        }

        return view('user.profile', compact(
            'user',
            'mesSuivis',
            'mesBrouillons',
            'mesLikes',
            'similarUsers',
            'favoriteRythme'
        ));
    }
}
