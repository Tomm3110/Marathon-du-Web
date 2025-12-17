@props(['article'])

<article>
    <h3>{{ $article->titre }}</h3>

    @if($article->image)
        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->titre }}" width="200">
    @endif

    <p>
        <strong>Résumé :</strong><br>
        {{ $article->resume }}
    </p>

    <ul>
        <li>Vues : {{ $article->nb_vues }}</li>
        <li>Statut :
            @if($article->en_ligne)
                En ligne
            @else
                <em>Brouillon</em>
            @endif
        </li>
    </ul>

    <a href="{{ route('article.show', $article->id) }}">Lire la suite</a>
</article>

<hr>