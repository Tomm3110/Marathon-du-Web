<div class="container">

    <x-stat-badge :user="$user" :articlesPublies="$articlesPublies"></x-stat-badge>

    <section>
        <h3>Ambiances (basées sur ses likes) 🎵</h3>
        <div class="tags-container">
            @forelse($rythmesPreferes as $rythme)
                <span class="badge bg-info text-dark">{{ $rythme->texte }}</span>
            @empty
                <p class="text-muted">Cet utilisateur n'a pas encore aimé assez d'articles pour définir son style.</p>
            @endforelse
        </div>
    </section>

    <hr>

    <section>
        <h3>Articles publiés</h3>
        <div class="grid">
            @forelse($articlesPublies as $article)
                <div class="card" style="margin-bottom: 15px;">
                    @if($article->image)
                        <a href="{{ route('article.show', $article) }}">
                            <img src="{{ asset($article->image) }}"
                                 alt="{{ $article->titre }}">
                        </a>
                    @endif
                    <div class="card-body">
                        <h5>
                            <a href="{{ route('article.show', $article) }}" style="text-decoration: none; color: inherit;">
                                {{ $article->titre }}
                            </a>
                        </h5>
                        <small class="text-muted">Publié le {{ $article->updated_at->format('d/m/Y') }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted">Cet utilisateur n'a pas encore publié d'article.</p>
            @endforelse
        </div>
    </section>

    <hr>

    <section>
        <h3>Articles qu'il aime ❤️</h3>
        <div class="grid">
            @forelse($user->likes as $article)
                <div class="card" style="margin-bottom: 15px;">
                    <div class="card-body">
                        <h5>{{ $article->titre }}</h5>
                    </div>
                </div>
            @empty
                <p>Aucun like pour le moment.</p>
            @endforelse
        </div>
    </section>
</div>