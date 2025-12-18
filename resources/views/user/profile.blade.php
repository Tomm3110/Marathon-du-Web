@extends("layout.app")

@section("contenu")
    <div class="account-container">
        @if (session('success'))
            <div class="glass-card mb-4" style="background: rgba(0, 255, 0, 0.05); border-color: rgba(0, 255, 0, 0.2); color: #fff;">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-hero">
            <div class="profile-avatar-container">
                <img src="{{ asset($user->avatar) }}" alt="Mon Avatar">
            </div>
            <div class="profile-info">
                <h1>Bonjour, {{ $user->name }}</h1>
                <p>{{ $user->email }}</p>

                <a href="{{ route('user.edit', $user) }}" class="edit-profile-btn">
                   Modifier mon profil
                </a>
            </div>
        </div>

        <div class="account-sections-grid">
            {{-- Left column : Drafts --}}
            <div class="glass-card">
                <h3 class="account-section-title">
                    Mes articles en cours
                </h3>
                @if($mesBrouillons->isEmpty())
                    <p style="color: var(--color-gray);">Aucun brouillon. <a href="{{ route('article.create') }}" style="color: #fff; text-decoration: underline;">Écrire un article ?</a></p>
                @else
                    <div class="brouillon-list">
                        @foreach($mesBrouillons as $article)
                            <div class="brouillon-card">
                                <div class="brouillon-info">
                                    <strong>{{ $article->titre }}</strong>
                                    <small>Modifié le {{ $article->updated_at->format('d/m/Y') }}</small>
                                </div>
                                <div class="brouillon-actions">
                                    <a href="#" class="btn-premium btn-premium-outline">Modifier</a>

                                    <form action="{{ route('article.activer', $article) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-premium btn-premium-primary">
                                            Activer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right column : Favorites & Following --}}
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <div class="glass-card">
                    <h3 class="account-section-title">
                        Mes Favoris
                    </h3>
                    @if($mesLikes->isEmpty())
                        <p style="color: var(--color-gray);">Vous n'avez pas encore aimé d'articles.</p>
                    @else
                        <ul class="list-premium">
                            @foreach($mesLikes as $like)
                                <li class="list-item-premium">
                                    <a href="{{ route('article.show', $like) }}">{{ $like->titre }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="glass-card">
                    <h3 class="account-section-title">
                        Mes Créateurs
                    </h3>
                    @if($mesSuivis->isEmpty())
                        <p style="color: var(--color-gray);">Vous ne suivez personne pour l'instant.</p>
                    @else
                        <div class="list-premium">
                            @foreach($mesSuivis as $suivi)
                                <a href="{{ route('user.show', $suivi) }}" class="list-item-premium">
                                    <img src="{{ asset($suivi->avatar) }}" class="creator-avatar-small">
                                    <span>{{ $suivi->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <section class="suggestions-section">
            <h2 class="account-section-title" style="font-size: 1.5rem;">Suggestions de profils</h2>

            @if($favoriteRythme)
                <p style="margin-bottom: 20px; color: var(--color-medium-gray);">
                    D'après vos lectures, vous semblez apprécier le rythme
                    <strong style="color: #fff;">"{{ $favoriteRythme->texte }}"</strong>. 
                    Voici d'autres membres qui partagent cet intérêt :
                </p>

                @if($similarUsers->isNotEmpty())
                    <div class="suggestion-grid">
                        @foreach($similarUsers as $simUser)
                            <div class="glass-card suggestion-card">
                                <img src="{{ asset($simUser->avatar) }}" class="creator-avatar-small" style="width: 80px; height: 80px; margin-bottom: 10px;">
                                <h3>{{ $simUser->name }}</h3>
                                <small>{{ $simUser->likes->count() }} articles aimés</small>
                                <a href="{{ route('user.show', $simUser) }}" class="btn-view-profile">
                                    Voir le profil
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-style: italic; color: var(--color-gray);">Aucun autre utilisateur n'a exactement les mêmes goûts pour l'instant. Vous êtes un précurseur !</p>
                @endif
            @else
                <p style="opacity: 0.6;">
                    <small>Aimez quelques articles pour que nous puissions vous suggérer des amis de lecture !</small>
                </p>
            @endif
        </section>
    </div>
@endsection