@extends("layout.app")

@section("contenu")
    <div>
        <div>
            <h1>{{ $user->name }}</h1>
            <img src="../../../resources/images/no-profile-picture.png" alt="">
            <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

            <div>
                <span><strong>{{ $user->suiveurs_count }}</strong> Abonnés</span> |
                <span><strong>{{ $user->suivis_count }}</strong> Abonnements</span>
            </div>

            <x-card-button-follow :user="$user" />
        </div>

        <hr>

        <section>
            <h3>Ses Ambiances (basées sur ses likes) 🎵</h3>
            <div>
                @forelse($rythmesPreferes as $rythme)
                    <span>{{ $rythme->texte }}</span>
                @empty
                    <p>Cet utilisateur n'a pas encore aimé assez d'articles pour définir son style.</p>
                @endforelse
            </div>
        </section>

        <hr>

        <section>
            <h3>Ses articles publiés</h3>
            <div>
                @forelse($articlesPublies as $article)
                    <div>
                        @if($article->image)
                            <a href="{{ route('article.show', $article) }}">
                                <img src="{{ asset($article->image) }}"
                                     alt="{{ $article->titre }}">
                            </a>
                        @endif
                        <div>
                            <h5>
                                <a href="{{ route('article.show', $article) }}">
                                    {{ $article->titre }}
                                </a>
                            </h5>
                            <small>Publié le {{ $article->updated_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                @empty
                    <p>Cet utilisateur n'a pas encore publié d'article.</p>
                @endforelse
            </div>
        </section>

        <hr>

        <section>
            <h3>Articles qu'il aime ❤️</h3>
            <div>
                @forelse($user->likes as $article)
                    <div>
                        <div>
                            <a href="{{ route('article.show', $article) }}">
                                <h5>{{ $article->titre }}</h5>
                            </a>
                        </div>
                    </div>
                @empty
                    <p>Aucun like pour le moment.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
