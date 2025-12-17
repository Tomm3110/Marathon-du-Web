<?php

namespace App\Http\Controllers;
use App\Models\Accessibilite;
use App\Models\Article;

use App\Models\Rythme;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $sessionKey = 'viewed_post_' . $article->id;

        if (!session()->has($sessionKey)) {
            $article->increment('nb_vues');
            session()->put($sessionKey, true);
        }
        $article->load([
            'editeur',
            'avis',
            'likes',
            'accessibilite',
            'conclusion',
            'rythme',
        ]);
        return view('article.show', compact('article'));
    }

    public function home(Request $request)
    {
        $query = Article::query()->where('en_ligne', true);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('resume', 'like', "%{$search}%");
            });
        }

        if ($request->has('rythme_id') && $request->rythme_id != '') {
            $query->where('rythme_id', $request->rythme_id);
        }

        if ($request->has('accessibilite_id') && $request->accessibilite_id != '') {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }

        $articlesFiltrés = $query->latest()->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();

        $recents = Article::where('en_ligne', true)->latest()->take(3)->get();
        $populaires = Article::where('en_ligne', true)->orderByDesc('nb_vues')->take(3)->get();

        return view('welcome', compact(
            'articlesFiltrés',
            'rythmes',
            'accessibilites',
            'recents',
            'populaires'
        ));
    }
}
