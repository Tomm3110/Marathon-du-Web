@props(['user', 'articlesPublies'])
<div class="header-profil">
    <img src="../../../resources/images/no-profile-picture.png" alt="">
    <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

    <div class="stats">
        <span><strong>{{ $user->suiveurs_count }}</strong> Abonnés</span> |
        <span><strong>{{ $user->suivis_count }}</strong> Abonnements</span>
        <br>
        <span><strong>{{ $articlesPublies->count() }}</strong> Articles publiés</span>

    </div>

    <x-card-button-follow :user="$user" />
</div>

<hr>