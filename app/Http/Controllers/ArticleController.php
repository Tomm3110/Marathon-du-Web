<?php

namespace App\Http\Controllers;
use App\Models\Article;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $article->increment('nb_vues');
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
