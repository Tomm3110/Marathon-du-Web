<div class="header-profil" style="margin-bottom: 30px;">
    <h1>{{ $user->name }}</h1>
    <img src="../../../resources/images/no-profile-picture.png" alt="">
    <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

    <div class="stats">
        <span><strong>{{ $user->suiveurs_count }}</strong> Abonnés</span> |
        <span><strong>{{ $user->suivis_count }}</strong> Abonnements</span>
        <span><strong>{{ $articlesPublies->count() }}</strong>Articles publiés</span>
    </div>

    <x-card-button-follow :user="$user" />
</div>

<hr>