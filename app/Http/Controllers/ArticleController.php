<?php

namespace App\Http\Controllers;
use App\Models\Article;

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
}
