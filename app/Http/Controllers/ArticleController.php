<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Film;
use App\Models\Rythme;
use App\Models\Conclusion;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function show(Article $article)
    {
        $sessionKey = 'viewed_post_'.$article->id;

        if (! session()->has($sessionKey)) {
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

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('register')->with('error', 'Vous devez être connecté');
        }

        $rythmes = \App\Models\Rythme::all();
        $accessibilites = \App\Models\Accessibilite::all();
        $conclusions = \App\Models\Conclusion::all();

        return view('article.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    public function store(Request $request)
    {
        if (! Auth::user()) {
            abort(403);
        }
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'media' => 'required|string',
            'en_ligne' => 'required|boolean',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $imagePath = '/images/' . $imageName;
        }

        $article = Article::create([
            'titre' => $validatedData['titre'],
            'resume' => $validatedData['resume'],
            'texte' => $validatedData['texte'],
            'image' => $imagePath ?? null,
            'media' => $validatedData['media'],
            'en_ligne' => $validatedData['en_ligne'],
            'user_id' => auth()->id(),
            'rythme_id' => $validatedData['rythme_id'],
            'accessibilite_id' => $validatedData['accessibilite_id'],
            'conclusion_id' => $validatedData['conclusion_id'],
        ]);

        if ($article->en_ligne) {
            $message = 'L\'article "' . $article->titre . '" a été publié avec succès !';
        } else {
            $message = 'Votre brouillon "' . $article->titre . '" a été sauvegardé. Vous pourrez le publier plus tard.';
        }

        return redirect()->route('article.show', ['article' => $article->id])
            ->with('success', $message);
    }

    public function home(Request $request)
    {

        $articleUtilisateur = auth()->user() ? auth()->user()->mesArticles : collect();

        $query = Article::query()->where('en_ligne', true);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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

        if ($request->has('conclusion_id') && $request->conclusion_id != '') {
            $query->where('conclusion_id', $request->conclusion_id);
        }

        $articlesFiltres = $query->latest()->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        $recents = Article::where('en_ligne', true)->latest()->take(3)->get();
        $populaires = Article::where('en_ligne', true)->orderByDesc('nb_vues')->take(3)->get();

        return view('welcome', compact(
            'articlesFiltres',
            'articleUtilisateur',
            'rythmes',
            'accessibilites',
            'conclusions',
            'recents',
            'populaires'
        ));
    }

    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }
        $rythmes = \App\Models\Rythme::all();
        $accessibilites = \App\Models\Accessibilite::all();
        $conclusions = \App\Models\Conclusion::all();
    
        return view('article.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function update(Request $request, Article $article)
    {

        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'media' => 'required|string',
            'en_ligne' => 'nullable|boolean',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        $validatedData['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validatedData['image'] = '/images/'.$imageName;
        }

        $article->update($validatedData);

        if ($article->en_ligne) {
            $message = 'L\'article a été mis à jour et est en ligne.';
        } else {
            $message = 'Les modifications du brouillon ont été enregistrées.';
        }

        return redirect()->route('article.show', ['article' => $article->id])
            ->with('success', 'L article "'.$article->titre.'" a été mise à jour avec succès.')
            ->with('success', $message);
    }

    public function destroy($id) {
        $article = Article::findOrFail($id);
        $article->delete();
        $previousUrl = url()->previous();
        if (str_contains($previousUrl, 'create') || str_contains($previousUrl, 'article/'.$id)) {
            return redirect()->route('homepage')->with('success', 'Article supprimé');
        }
        return redirect()->back()->with('success', 'Article supprimé');
    }

    public function toggleLike(Request $request, Article $article)
    {
        $user = Auth::user();
        $nature = $request->boolean('is_like');

        $existingVote = $article->likes()->where('user_id', $user->id)->first();

        if ($existingVote) {
            if ((bool) $existingVote->pivot->nature === $nature) {
                $article->likes()->detach($user->id);
            } else {
                $article->likes()->updateExistingPivot($user->id, ['nature' => $nature]);
            }

        } else {
            $article->likes()->attach($user->id, ['nature' => $nature]);
        }

        return back();
    }

    public function exportMarkdown(Article $article) // export article in .md format
    {
        // prepare .md
        $content = "# {$article->titre}\n\n";
        $content .= "> Publié le {$article->created_at->format('d/m/Y')} par @{$article->editeur->name}\n";
        $content .= "> Vues : {$article->nb_vues}\n";
        $content .= "> likes : {$article->likes->where('pivot.nature', 1)->count()} | dislikes : {$article->likes->where('pivot.nature', 0)->count()}\n\n";
        $content .= "## Résumé\n";
        $content .= "{$article->resume}\n\n";
        $content .= "## Contenu\n";
        $content .= "{$article->texte}\n\n";
        $content .= "## Caracteristiques\n";
        $content .= "> __Rythme :__ {$article->rythme->texte}\n";
        $content .= "> __Accessibilité :__ {$article->accessibilite->texte}\n";
        $content .= "> __Conclusion :__ {$article->conclusion->texte}\n";

        // prepare filename
        $fileName = Str::slug($article->titre).'.md';

        // send .md file
        return response($content)
            ->header('Content-Type', 'text/markdown')
            ->header('Content-Disposition', "attachment; filename=\"{$fileName}\"");
    }

    public function activer(Article $article) {
        $article->en_ligne = true;
        $article->save();
        return back()->with('success', 'L\'article a été publié avec succès !');
    }
}
