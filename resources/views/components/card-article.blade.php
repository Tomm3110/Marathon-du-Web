@props(['article', 'showMeta' => true])

<article class="grid-article">
    <a href="{{ route('article.show', $article) }}">
        <h4>{{ $article->titre }}</h4>
    </a>
    @if($showMeta)
        <div class="article-meta-small">
            Par <a href="{{ route('user.show', $article->editeur) }}">
                {{ "@" . $article->editeur->name }}
            </a>
            • mis à jour le {{ $article->updated_at?->format('d/m/Y') ?? $article->created_at->format('d/m/Y') }}
        </div>
    @endif
    @if ($article->image)
        <div class="grid-image">
            <a href="{{ route('article.show', $article) }}">
                <img src="{{ asset($article->image) }}" alt="Disco">
            </a>
        </div>
    @endif

    @if(!$showMeta)
        @if(Auth::check() && $article->user_id === Auth::id())
            <a href="{{ route('article.edit', $article) }}">Modifier</a>
            <form action="{{ route('article.destroy', $article->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick=" return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                    Supprimer
                </button>
            </form>
        @endif
    @endif

    @if($showMeta)
        <p class="sidebar-excerpt"> {{ $article->resume }}</p>
        <a href="{{ route('article.show', $article->id) }}" class="read-more-small">Lire la suite ➝</a>
    @endif
</article>
