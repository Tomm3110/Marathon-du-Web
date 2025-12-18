@extends('layout.app')

@section('contenu')
<div class="account-container">
    <div class="section-header">
        <span class="line"></span>
        <h1>Auteurs</h1>
        <span class="line"></span>
    </div>

    {{-- Filter Bar --}}
    <form action="{{ route('auteurs') }}" method="GET" class="filter-section auteurs-filter-bar">
        <input type="text" name="search_user" value="{{ request('search_user') }}" placeholder="Nom d'un auteur..." class="filter-input-text">

        <select name="accessibilite_id" class="filter-select">
            <option value="">Accès: Toutes</option>
            @foreach ($accessibilites as $opt)
                <option value="{{ $opt->id }}" {{ request('accessibilite_id') == $opt->id ? 'selected' : '' }}>
                    {{ $opt->texte }}
                </option>
            @endforeach
        </select>

        <select name="rythme_id" class="filter-select">
            <option value="">Rythme: Tous</option>
            @foreach ($rythmes as $opt)
                <option value="{{ $opt->id }}" {{ request('rythme_id') == $opt->id ? 'selected' : '' }}>
                    {{ $opt->texte }}
                </option>
            @endforeach
        </select>

        <select name="conclusion_id" class="filter-select">
            <option value="">Conclusion: Toutes</option>
            @foreach ($conclusions as $opt)
                <option value="{{ $opt->id }}" {{ request('conclusion_id') == $opt->id ? 'selected' : '' }}>
                    {{ $opt->texte }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-filter">Filtrer</button>

        @if (request()->hasAny(['search_user', 'rythme_id', 'accessibilite_id', 'conclusion_id']))
            <a href="{{ route('auteurs') }}" class="btn-reset" title="Réinitialiser">✕ Effacer</a>
        @endif
    </form>

    <div class="auteurs-list">
        @foreach ($users as $auteur)
            <div class="glass-card auteur-section">
                <div class="auteur-header">
                    <div class="auteur-info-main">
                        <div class="auteur-avatar">
                            <img src="{{ asset($auteur->avatar ?: 'images/no-profile-picture.png') }}" alt="{{ $auteur->name }}">
                        </div>
                        <div class="auteur-text">
                            <a href="{{ route('user.show', $auteur) }}" class="auteur-name">
                                {{ '@' . $auteur->name }}
                            </a>
                            <p class="auteur-stats">{{ $auteur->mesArticles->count() }} articles publiés</p>
                        </div>
                    </div>
                </div>
                
                <div class="auteur-articles-grid">
                    @foreach ($auteur->mesArticles as $article)
                        <x-card-article :article="$article" :showMeta="false" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
