<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function show(User $user)
    {
        $user->load('likes');

        $user->loadCount(['suiveurs', 'suivis']);

        $rythmesPreferes = $user->rythmesPreferes();

        $jeLeSuis = $user->estSuiviPar(Auth::user());

        $articlesPublies = $user->mesArticles()
            ->where('en_ligne', true)
            ->latest()
            ->get();

        return view('user.user', compact('user', 'rythmesPreferes', 'jeLeSuis', 'articlesPublies'));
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

    public function dashboard()
    {
        $user = Auth::user();
        $user->loadCount(['suivis', 'suiveurs']);
        $articlesPublies = $user->mesArticles()
            ->where('en_ligne', true)
            ->get();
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
                    ->whereHas('likes', function ($query) use ($favRythmeId) {
                        $query->where('rythme_id', $favRythmeId);
                    })
                    ->inRandomOrder()
                    ->take(4)
                    ->get();
            }
        }

        return view('user.profile', compact(
            'user',
            'articlesPublies',
            'mesSuivis',
            'mesBrouillons',
            'mesLikes',
            'similarUsers',
            'favoriteRythme'
        ));
    }

    public function edit(User $user)
    {
        if (auth()->id() !== $user->id) {
            abort(403, "Vous n'avez pas le droit de modifier ce profil.");
        }

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (auth()->id() !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'avatar' => 'nullable|image|max:2048',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::exists($user->avatar)) {
                Storage::delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = 'storage/'.$path;
        }

        if (! empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return redirect()->route('user.dashboard', $user)->with('success', 'Profil mis à jour avec succès !');
    }

    public function auteurs(Request $request)
    {
        $query = User::query();

        // Filtre sur le nom de l'auteur (champ 'search_user')
        if ($request->has('search_user') && $request->search_user != '') {
            $query->where('name', 'like', "%{$request->search_user}%");
        }

        // 3. Filtre sur les articles de l'auteur
        // On utilise whereHas pour ne garder que les auteurs qui ont au moins un article correspondant
        $query->whereHas('mesArticles', function ($q) use ($request) {
            $q->where('en_ligne', true); // Ta condition de base

            if ($request->has('rythme_id') && $request->rythme_id != '') {
                $q->where('rythme_id', $request->rythme_id);
            }

            if ($request->has('accessibilite_id') && $request->accessibilite_id != '') {
                $q->where('accessibilite_id', $request->accessibilite_id);
            }

            if ($request->has('conclusion_id') && $request->conclusion_id != '') {
                $q->where('conclusion_id', $request->conclusion_id);
            }
        });

        // 4. On charge aussi les articles filtrés pour l'affichage dans la vue (Eager Loading)
        $users = $query->with(['mesArticles' => function ($q) use ($request) {
            $q->where('en_ligne', true);

            if ($request->has('rythme_id') && $request->rythme_id != '') {
                $q->where('rythme_id', $request->rythme_id);
            }

            if ($request->has('accessibilite_id') && $request->accessibilite_id != '') {
                $q->where('accessibilite_id', $request->accessibilite_id);
            }

            if ($request->has('conclusion_id') && $request->conclusion_id != '') {
                $q->where('conclusion_id', $request->conclusion_id);
            }
        }])->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('user.auteurs', compact(
            'users',
            'rythmes',
            'accessibilites',
            'conclusions',
        ));
    }
}
