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

        return view('user.profil', compact('user', 'rythmesPreferes', 'jeLeSuis'));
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
}
