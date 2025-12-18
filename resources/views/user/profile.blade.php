@extends("layout.app")

@section("contenu")
    <div>
        @if (session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif
        <div>
            <div>
                <img src="{{ $user->avatar }}" alt="Mon Avatar">
                <div>
                    <h1>{{ $user->name }}</h1>
                    <p>{{ $user->email }}</p>

                    <a href="{{ route('user.edit', $user) }}">
                        ️ Modifier mon profil
                    </a>
                </div>
            </div>
        </div>

        <hr>

            <x-stat-badge :user="$user" :articlesPublies="$articlesPublies"></x-stat-badge>

        <div>
            <div>
                <h3>Mes articles en cours de rédaction</h3>
                @if($mesBrouillons->isEmpty())
                    <p>Aucun brouillon. <a href="{{ route('article.create') }}">Écrire un article ?</a></p>
                @else
                    <div>
                        @foreach($mesBrouillons as $article)
                            <div>
                                <div>
                                    <strong>{{ $article->titre }}</strong>
                                    <br>
                                    <small>Modifié le {{ $article->updated_at->format('d/m/Y') }}</small>
                                </div>
                                <a href="{{route('article.edit')}}" class="btn btn-sm btn-primary">Modifier</a>

                                <form action="{{ route('article.activer', $article) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">
                                        Activer
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        <section>
            <h3>Articles publiés</h3>
            <div class="grid">
                @forelse($articlesPublies as $article)
                    <div class="card">
                        @if($article->image)
                            <a href="{{ route('article.show', $article) }}">
                                <img src="{{ asset($article->image) }}"
                                     alt="{{ $article->titre }}">
                            </a>
                        @endif
                        <div class="card-body">
                            <h5>
                                <a href="{{ route('article.show', $article) }}">
                                    {{ $article->titre }}
                                </a>
                            </h5>
                            <small class="text-muted">Publié le {{ $article->updated_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Vous n'avez publié aucun article pour le moment.</p>
                @endforelse
            </div>

        <div class="col-md-6">
            <h3>Mes Favoris</h3>
            <div class="card p-3">
                @if($mesLikes->isEmpty())
                    <p class="text-muted">Vous n'avez pas encore aimé d'articles.</p>
                @else
                    <ul class="list-unstyled">
                        @foreach($mesLikes as $like)
                            <li class="mb-2">
                                <a href="#">{{ $like->titre }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
            <div>
                <h3>Mes Favoris</h3>
                <div>
                    @if($mesLikes->isEmpty())
                        <p>Vous n'avez pas encore aimé d'articles.</p>
                    @else
                        <ul>
                            @foreach($mesLikes as $like)
                                <li class="mb-2">
                                    <a href="{{ route('article.show', $like) }}">{{ $like->titre }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div>
                <h3>Je suis ces créateurs</h3>
                <div>
                    @if($mesSuivis->isEmpty())
                        <p>Vous ne suivez personne pour l'instant.</p>
                    @else
                        <div>
                            @foreach($mesSuivis as $suivi)
                                <a href="{{ route('user.show', $suivi) }}">
                                    <div>
                                        <img src="{{ $suivi->avatar }}">
                                        {{ $suivi->name }}
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

            <section>
                <h2>👥 Suggestions de profils</h2>

                @if($favoriteRythme)
                    <p>
                        D'après vos lectures, vous semblez apprécier le rythme
                        <strong>"{{ $favoriteRythme->texte }}"</strong>.
                        Voici d'autres membres qui partagent cet intérêt :
                    </p>

                    @if($similarUsers->isNotEmpty())
                        <div>
                            @foreach($similarUsers as $simUser)
                                <div>
                                    <h3>{{ $simUser->name }}</h3>

                                    <small>{{ $simUser->likes->count() }} articles aimés</small>

                                    <div>
                                        <a href="{{ route('user.show', $simUser) }}">
                                            Voir le profil
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p><em>Aucun autre utilisateur n'a exactement les mêmes goûts pour l'instant. Vous êtes un précurseur !</em></p>
                    @endif

                @else
                    <p>
                        <small>Aimez quelques articles pour que nous puissions vous suggérer des amis de lecture !</small>
                    </p>
                @endif
            </section>
    </div>
@endsection