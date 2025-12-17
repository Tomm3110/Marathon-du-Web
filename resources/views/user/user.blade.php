<div class="container">
    <div class="header-profil" style="margin-bottom: 30px;">
        <h1>{{ $user->name }}</h1>
        <img src="../../../resources/images/no-profile-picture.png" alt="">
        <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

        <div class="stats">
            <span><strong>{{ $user->suiveurs_count }}</strong> Abonnés</span> |
            <span><strong>{{ $user->suivis_count }}</strong> Abonnements</span>
        </div>

        @auth
            @if(Auth::id() !== $user->id)
                <form action="{{ route('user.follow', $user) }}" method="POST" style="margin-top: 10px;">
                    @csrf
                    <button type="submit" class="btn {{ $jeLeSuis ? 'btn-secondary' : 'btn-primary' }}">
                        {{ $jeLeSuis ? 'Ne plus suivre' : 'Suivre' }}
                    </button>
                </form>
            @endif
        @endauth
    </div>

    <hr>

    <section>
        <h3>Ses Ambiances (basées sur ses likes) 🎵</h3>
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