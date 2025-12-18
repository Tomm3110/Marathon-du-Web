@extends('layout.app')

@section('contenu')

  <section class="hero">
        <video class="hero-video-bg" autoplay loop muted playsinline>
            <source src="{{ asset('images/Vidéo_en_boucle_infinie_générée.mp4') }}" type="video/mp4">
        </video>
        <div class="container-fluid">
            <img src="{{ asset('images/TexteDiscoveries.png') }}" alt="DISCOVERIES" class="hero-title-image">
        </div>
    </section>


    <form action="{{ route('homepage') }}" method="GET" class="filter-section">
        <a href="{{ route('article.create') }}" class="create-article-btn" title="créer">+ Créer</a>

        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Mots-clés..." class="filter-input-text">

        <select name="rythme_id" id="rythme" class="filter-select">
            <option value="">Rythme: Tous</option>
            @foreach ($rythmes as $rythme)
                <option value="{{ $rythme->id }}" {{ request('rythme_id') == $rythme->id ? 'selected' : '' }}>
                    {{ $rythme->texte }}
                </option>
            @endforeach
        </select>

        <select name="accessibilite_id" id="access" class="filter-select">
            <option value="">Accès: Toutes</option>
            @foreach ($accessibilites as $access)
                <option value="{{ $access->id }}" {{ request('accessibilite_id') == $access->id ? 'selected' : '' }}>
                    {{ $access->texte }}
                </option>
            @endforeach
        </select>

        <select name="conclusion_id" id="conclusion" class="filter-select">
            <option value="">Conclusion: Toutes</option>
            @foreach ($conclusions as $opt)
                <option value="{{ $opt->id }}" {{ request('conclusion_id') == $opt->id ? 'selected' : '' }}>
                    {{ $opt->texte }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-filter">Filtrer</button>

        @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id', 'conclusion_id']))
            <a href="{{ route('homepage') }}" class="btn-reset" title="Réinitialiser">✕ Effacer</a>
        @endif
    </form>


    @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))

        <div class="search-results-section">
            <div class="section-header">
                <span class="line"></span>
                <h2>Résultats de la recherche</h2>
            </div>

            @if ($articlesFiltres->isEmpty())
                <div class="no-results-card">
                    <p>Aucun article ne correspond à vos critères. Essayez d'élargir votre recherche.</p>
                </div>
            @else
                <div class="search-results-grid">
                    @foreach ($articlesFiltres as $article)
                        <x-card-article :article="$article" />
                    @endforeach
                </div>
            @endif
        </div>

    @else
        @if ($recents->isNotEmpty())

            <div class="content-grid">

                <section class="featured-section">
                    <div class="section-header">
                        <span class="line"></span>
                        <h2>Article à la une</h2>
                    </div>

                    <article class="featured-article">
                        {{-- On utilise first() c'est plus propre que [0] --}}
                        <x-card-article :article="$recents->first()" />
                    </article>
                </section>

                <aside class="sidebar-section">
                    <div class="section-header">
                        <span class="line"></span>
                        <h2>À lire aussi</h2>
                    </div>

                    <div class="sidebar-articles">
                        {{-- VÉRIFICATION : On regarde s'il y a plus d'1 article (donc s'il y a des articles pour la sidebar) --}}
                        @if ($recents->count() > 1)
                            @foreach ($recents->slice(1) as $article)
                                <x-card-article :article="$article" />
                            @endforeach
                        @else
                            <p>Pas d'autres articles récents pour le moment.</p>
                        @endif
                    </div>
                </aside>
            </div>

        @else
            <p>Aucun article n'a encore été publié sur le site.</p>
        @endif

        {{-- VÉRIFICATION : On affiche la section seulement s'il y a des articles populaires --}}
        @if ($populaires->isNotEmpty())
            <section class="most-viewed-section">
                <div class="section-header">
                    <span class="line"></span>
                    <h2>Les plus vus</h2>
                </div>

                <div class="most-viewed-grid">
                    @foreach ($populaires as $article)
                        <x-card-article :article="$article" />
                    @endforeach
                </div>
            </section>
        @endif

        @auth
            {{-- VÉRIFICATION : On affiche la section seulement si l'utilisateur a des articles --}}
            @if ($articleUtilisateur->isNotEmpty())
                <section class="most-viewed-section">
                    <div class="section-header">
                        <span class="line"></span>
                        <h2>Vos articles</h2>
                    </div>

                    <div class="most-viewed-grid">
                        @foreach ($articleUtilisateur as $article)
                            <x-card-article :article="$article" />
                        @endforeach
                    </div>
                </section>
            @else
                {{-- Optionnel : Message si l'utilisateur n'a rien posté --}}
                <section class="most-viewed-section">
                    <div class="section-header">
                        <span class="line"></span>
                        <h2>Vos articles</h2>
                    </div>
                    <p>Vous n'avez pas encore publié d'articles.</p>
                </section>
            @endif
        @endauth

    @endif

@endsection