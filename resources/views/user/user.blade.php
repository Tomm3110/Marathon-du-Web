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

        <section class="glass-card">
            <h3>Articles publiés</h3>
            <div class="grid">
                @forelse($articlesPublies as $article)
                    <a href="{{route('article.show', $article)}}">
                        <x-card-article :article="$article" :showMeta="false"/>
                    </a>
                @empty
                    <p class="text-muted">Vous n'avez publié aucun article pour le moment.</p>
                @endforelse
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
