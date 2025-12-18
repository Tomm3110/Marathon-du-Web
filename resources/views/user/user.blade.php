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

                <div style="margin: 15px 0; display: flex; gap: 20px;">
                    <div style="text-align: center;">
                        <span style="display: block; font-size: 1.2rem; font-weight: 800; color: #fff;">{{ $user->suiveurs_count }}</span>
                        <span style="font-size: 0.7rem; color: var(--color-gray); text-transform: uppercase;">Abonnés</span>
                    </div>
                    <div style="text-align: center;">
                        <span style="display: block; font-size: 1.2rem; font-weight: 800; color: #fff;">{{ $user->suivis_count }}</span>
                        <span style="font-size: 0.7rem; color: var(--color-gray); text-transform: uppercase;">Abonnements</span>
                    </div>
                </div>

                <div class="profile-actions" style="margin-top: 20px;">
                    <x-card-button-follow :user="$user" />
                </div>
            </div>
        </div>

        <div class="account-sections-grid">
            {{-- Left column : Published articles --}}
            <div class="glass-card">
                <h3 class="account-section-title">Articles publiés</h3>
                @if($articlesPublies->isEmpty())
                    <p style="color: var(--color-gray);">Cet utilisateur n'a pas encore publié d'article.</p>
                @else
                    <div class="search-results-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                        @foreach($articlesPublies as $article)
                            <x-card-article :article="$article" :showMeta="false"/>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right column : Ambiances & Likes --}}
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <div class="glass-card">
                    <h3 class="account-section-title">Ses Ambiances</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        @forelse($rythmesPreferes as $rythme)
                            <span style="padding: 8px 16px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 100px; font-size: 0.85rem; color: #fff; font-weight: 600;">
                                {{ $rythme->texte }}
                            </span>
                        @empty
                            <p style="color: var(--color-gray); font-size: 0.9rem;">Pas encore d'ambiance définie.</p>
                        @endforelse
                    </div>
                </div>

                <div class="glass-card">
                    <h3 class="account-section-title">Articles aimés</h3>
                    @if($user->likes->isEmpty())
                        <p style="color: var(--color-gray);">Aucun like pour le moment.</p>
                    @else
                        <ul class="list-premium">
                            @foreach($user->likes->take(10) as $article)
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
