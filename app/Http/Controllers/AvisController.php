<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Article $article)
    {
        if (!Auth::user()) {
            abort(403);
        }
        $validatedData = $request->validate([
            'contenu' => 'required|string|max:255',
        ]);

        $avis = Avis::create([
            'contenu' => $validatedData['contenu'],
            'article_id' =>  $article->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('article.show', $article)
            ->with('success', 'L avis a été publiée avec succès !');
    }
}
