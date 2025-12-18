@props(['user', 'articlesPublies'])
<div class="stat-badge-container glass-card">
    <div class="stat-item">
        <span class="stat-value">{{ $user->created_at->format('d/m/Y') }}</span>
        <span class="stat-label">Membre depuis</span>
    </div>
    
    <div class="stat-divider"></div>

    <div class="stat-item">
        <span class="stat-value">{{ $user->suiveurs_count }}</span>
        <span class="stat-label">Abonnés</span>
    </div>

    <div class="stat-divider"></div>

    <div class="stat-item">
        <span class="stat-value">{{ $user->suivis_count }}</span>
        <span class="stat-label">Abonnements</span>
    </div>

    <div class="stat-divider"></div>

    <div class="stat-item">
        <span class="stat-value">{{ $articlesPublies->count() }}</span>
        <span class="stat-label">Articles publiés</span>
    </div>
</div>