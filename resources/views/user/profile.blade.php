@extends("layout.app")

@section("contenu")
    <div class="account-container">
        @if (session('success'))
            <div class="glass-card mb-4" style="background: rgba(0, 255, 0, 0.05); border-color: rgba(0, 255, 0, 0.2); color: #fff; padding: 15px; border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-hero">
            <div class="profile-avatar-container">
                <img src="{{ $user->avatar ?: asset('images/no-profile-picture.png') }}" alt="Mon Avatar">
            </div>
            <div class="profile-info">
                <h1>Bonjour, {{ $user->name }}</h1>
                <p>{{ $user->email }}</p>

                <a href="{{ route('user.edit', $user) }}" class="btn-premium btn-premium-outline" style="margin-top: 15px; display: inline-block;">
                    Modifier mon profil
                </a>
            </div>
        </div>

        <div style="margin: 30px 0;">
            <x-stat-badge :user="$user" :articlesPublies="$articlesPublies"></x-stat-badge>
        </div>

        <div class="account-sections-grid">
            {{-- Left column : Drafts --}}
            <div class="glass-card">
                <h3 class="account-section-title">Mes articles en cours</h3>
                @if($mesBrouillons->isEmpty())
                    <p style="color: var(--color-gray);">Aucun brouillon en cours. <a href="{{ route('article.create') }}" style="color: #fff; text-decoration: underline;">Écrire un article ?</a></p>
                @else
                    <div class="brouillon-list">
                        @foreach($mesBrouillons as $article)
                            <div class="brouillon-card">
                                <div class="brouillon-info">
                                    <strong style="font-size: 1.1rem; color: #fff;">{{ $article->titre }}</strong>
                                    <br>
                                    <small style="color: var(--color-gray);">Modifié le {{ $article->updated_at->format('d/m/Y') }}</small>
                                </div>
                                <div class="brouillon-actions">
                                    <a href="{{route('article.edit', $article)}}" class="btn-premium btn-premium-outline">Modifier</a>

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
                    <h3 class="account-section-title">Mes Favoris</h3>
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
                    <h3 class="account-section-title">Je suis ces créateurs</h3>
                    @if($mesSuivis->isEmpty())
                        <p style="color: var(--color-gray);">Vous ne suivez personne pour l'instant.</p>
                    @else
                        <div class="list-premium">
                            @foreach($mesSuivis as $suivi)
                                <a href="{{ route('user.show', $suivi) }}" class="list-item-premium" style="display: flex; align-items: center; gap: 12px;">
                                    <img src="{{ $suivi->avatar ?: asset('images/no-profile-picture.png') }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                    <span>{{ $suivi->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <section class="glass-card" style="margin-top: 30px;">
            <h3 class="account-section-title">Articles publiés</h3>
            @if($articlesPublies->isEmpty())
                <p style="color: var(--color-gray);">Vous n'avez publié aucun article pour le moment.</p>
            @else
                <div class="search-results-grid" style="margin-top: 20px;">
                    @foreach($articlesPublies as $article)
                        <x-card-article :article="$article" :showMeta="false"/>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="glass-card" style="margin-top: 30px;">
            <h2 class="account-section-title" style="font-size: 1.5rem;">👥 Suggestions de profils</h2>

            @if($favoriteRythme)
                <p style="margin-bottom: 20px; color: var(--color-medium-gray);">
                    D'après vos lectures, vous semblez apprécier le rythme
                    <strong style="color: #fff;">"{{ $favoriteRythme->texte }}"</strong>. 
                    Voici d'autres membres qui partagent cet intérêt :
                </p>

                @if($similarUsers->isNotEmpty())
                    <div class="suggestion-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
                        @foreach($similarUsers as $simUser)
                            <div class="glass-card suggestion-card" style="text-align: center; padding: 20px;">
                                <img src="{{ $simUser->avatar ?: asset('images/no-profile-picture.png') }}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 2px solid rgba(255,255,255,0.1);">
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">{{ $simUser->name }}</h3>
                                <small style="display: block; color: var(--color-gray); margin-bottom: 15px;">{{ $simUser->likes->count() }} articles aimés</small>
                                <a href="{{ route('user.show', $simUser) }}" class="btn-premium btn-premium-outline" style="font-size: 0.8rem; padding: 8px 12px;">
                                    Voir le profil
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-style: italic; color: var(--color-gray);">Aucun autre utilisateur n'a exactement les mêmes goûts pour l'instant. Vous êtes un précurseur !</p>
                @endif
            @else
                <p style="opacity: 0.6; color: var(--color-gray);">
                    <small>Aimez quelques articles pour que nous puissions vous suggérer des amis de lecture !</small>
                </p>
            @endif
        </section>
    </div>
@endsection