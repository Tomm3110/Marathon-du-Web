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


    <div class="filter-section">
        <a href="{{ route('article.create') }}" class="create-article-btn" title="créer">
            + Créer un article
        </a>

        <form action="{{ route('homepage') }}" method="GET" class="filter-form">
            <div class="filter-group">
                <label for="search">Mots-clés</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Ex: Titre, résumé...">
            </div>

            <div class="filter-group">
                <label for="rythme">Rythme</label>
                <select name="rythme_id" id="rythme">
                    <option value="">-- Tous les rythmes --</option>
                    @foreach ($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" {{ request('rythme_id') == $rythme->id ? 'selected' : '' }}>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="access">Accessibilité</label>
                <select name="accessibilite_id" id="access">
                    <option value="">-- Toutes --</option>
                    @foreach ($accessibilites as $access)
                        <option value="{{ $access->id }}" {{ request('accessibilite_id') == $access->id ? 'selected' : '' }}>
                            {{ $access->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">Filtrer</button>
                
                @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))
                    <a href="{{ route('homepage') }}" class="btn-reset" title="Réinitialiser">
                        ✕ Effacer les filtres
                    </a>
                @endif
            </div>
        </form>
    </div>


    @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))

        <h2>Résultats de la recherche</h2>

        @if ($articlesFiltres->isEmpty())
            <p>Aucun article ne correspond à vos critères.</p>
        @else
            @foreach ($articlesFiltres as $article)
                <x-card-article :article="$article" />
            @endforeach
        @endif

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