<div class="container dashboard-container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="profile-header">
        <div class="d-flex align-items-center">
            <img src="{{ $user->avatar }}" alt="Mon Avatar" class="avatar-lg">
            <div class="ms-3">
                <h1>{{ $user->name }} </h1>
                <p>{{ $user->email }}</p>

                <a href="{{ route('user.edit', $user) }}" class="btn btn-outline-primary btn-sm">
                    ️ Modifier mon profil
                </a>
            </div>
        </div>
    </div>

    <hr>

        <x-stat-badge :user="$user" :articlesPublies="$articlesPublies"></x-stat-badge>

    <div class="row">
        <div class="col-md-12 mb-4">
            <h3>Mes articles en cours de rédaction</h3>
            @if($mesBrouillons->isEmpty())
                <p class="text-muted">Aucun brouillon. <a href="{{ route('article.create') }}">Écrire un article ?</a></p>
            @else
                <div class="list-group">
                    @foreach($mesBrouillons as $article)
                        <div>
                            <div>
                                <strong>{{ $article->titre }}</strong>
                                <br>
                                <small class="text-muted">Modifié le {{ $article->updated_at->format('d/m/Y') }}</small>
                            </div>
                            <a href="{{route('article.edit', $article)}}">Modifier</a>

                            <form action="{{ route('article.activer', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">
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

        <div class="col-md-6">
            <h3>Je suis ces créateurs</h3>
            <div class="card p-3">
                @if($mesSuivis->isEmpty())
                    <p class="text-muted">Vous ne suivez personne pour l'instant.</p>
                @else
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($mesSuivis as $suivi)
                            <a href="{{ route('user.show', $suivi) }}" class="text-decoration-none">
                                <div class="badge bg-light text-dark border p-2 d-flex align-items-center">
                                    <img src="{{ $suivi->avatar }}" class="avatar-xs rounded-circle me-2" style="width:20px;">
                                    {{ $suivi->name }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        </section>
    </div>

        <section class="suggestions-section" style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 30px;">
            <h2>👥 Suggestions de profils</h2>

            @if($favoriteRythme)
                <p>
                    D'après vos lectures, vous semblez apprécier le rythme
                    <strong>"{{ $favoriteRythme->texte }}"</strong>.
                    Voici d'autres membres qui partagent cet intérêt :
                </p>

                @if($similarUsers->isNotEmpty())
                    <div class="users-grid" style="display: flex; gap: 15px; flex-wrap: wrap;">
                        @foreach($similarUsers as $simUser)
                            <div class="user-card" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: white; width: 200px; text-align: center;">
                                <h3 style="margin: 10px 0;">{{ $simUser->name }}</h3>

                                <small style="color: #666;">{{ $simUser->likes->count() }} articles aimés</small>

                                <div style="margin-top: 15px;">
                                    <a href="{{ route('user.show', $simUser) }}" style="text-decoration: none; color: blue;">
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