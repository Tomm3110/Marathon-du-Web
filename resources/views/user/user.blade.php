@extends("layout.app")

@section("contenu")
    <div class="account-container">
        <div class="profile-hero">
            <div class="profile-avatar-container">
                <img src="{{ asset($user->avatar ?: 'images/no-profile-picture.png') }}" alt="Avatar de {{ $user->name }}">
            </div>
            <div class="profile-info">
                <h1>{{ $user->name }}</h1>
                <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

                <div style="margin: 15px 0; color: var(--color-medium-gray);">
                    <span style="color: #fff; font-weight: 700;">{{ $user->suiveurs_count }}</span> Abonnés |
                    <span style="color: #fff; font-weight: 700;">{{ $user->suivis_count }}</span> Abonnements
                </div>

                <div class="profile-actions" style="margin-top: 20px;">
                    <x-card-button-follow :user="$user" />
                </div>
            </div>
        </div>

        <div class="account-sections-grid">
            {{-- Left column : Published articles --}}
            <div class="glass-card">
                <h3 class="account-section-title">
                    Articles publiés
                </h3>
                @if($articlesPublies->isEmpty())
                    <p style="color: var(--color-gray);">Cet utilisateur n'a pas encore publié d'article.</p>
                @else
                    <div class="brouillon-list">
                        @foreach($articlesPublies as $article)
                            <div class="brouillon-card">
                                <div class="brouillon-info" style="display: flex; align-items: center; gap: 15px;">
                                    @if($article->image)
                                        <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" 
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                    @endif
                                    <div>
                                        <a href="{{ route('article.show', $article) }}" style="display: block; font-weight: 600; font-size: 1.1rem;">
                                            {{ $article->titre }}
                                        </a>
                                        <small style="color: var(--color-gray);">Dernière mise à jour le {{ $article->updated_at->format('d/m/Y') }}</small>
                                    </div>
                                </div>
                                <div class="brouillon-actions">
                                    <a href="{{ route('article.show', $article) }}" class="btn-premium btn-premium-outline">Lire</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right column : Ambiances & Likes --}}
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <div class="glass-card">
                    <h3 class="account-section-title">
                        Ambiances favorites
                    </h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        @forelse($rythmesPreferes as $rythme)
                            <span style="padding: 6px 12px; background: rgba(255, 255, 255, 0.1); border-radius: 20px; font-size: 0.9rem;">
                                {{ $rythme->texte }}
                            </span>
                        @empty
                            <p style="color: var(--color-gray); font-size: 0.9rem;">Pas encore d'ambiance définie.</p>
                        @endforelse
                    </div>
                </div>

                <div class="glass-card">
                    <h3 class="account-section-title">
                        Articles aimés
                    </h3>
                    @if($user->likes->isEmpty())
                        <p style="color: var(--color-gray);">Aucun like pour le moment.</p>
                    @else
                        <ul class="list-premium">
                            @foreach($user->likes as $article)
                                <li class="list-item-premium">
                                    <a href="{{ route('article.show', $article) }}">{{ $article->titre }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
