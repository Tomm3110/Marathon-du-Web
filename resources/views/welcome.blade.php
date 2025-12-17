@extends('layout.app')

@section('contenu')
    <!-- Title -->
    <h1 class="main-title">Accueil</h1>

    <div>
        <a href="{{ route('article.create') }}" title="creer">
            + créer article
        </a>
    </div>

    <form action="{{ route('homepage') }}" method="GET">

        <label for="search">Mots-clés :</label>
        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Ex: Titre, résumé...">

        <label for="rythme">Rythme :</label>
        <select name="rythme_id" id="rythme">
            <option value="">-- Tous les rythmes --</option>
            @foreach ($rythmes as $rythme)
                <option value="{{ $rythme->id }}" {{ request('rythme_id') == $rythme->id ? 'selected' : '' }}>
                    {{ $rythme->texte }}
                </option>
            @endforeach
        </select>

        <label for="access">Accessibilité :</label>
        <select name="accessibilite_id" id="access">
            <option value="">-- Toutes --</option>
            @foreach ($accessibilites as $access)
                <option value="{{ $access->id }}" {{ request('accessibilite_id') == $access->id ? 'selected' : '' }}>
                    {{ $access->texte }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>

        @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))
            <a href="{{ route('homepage') }}" title="Réinitialiser">
                [X] Effacer les filtres
            </a>
        @endif

    </form>

    <hr>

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
        <!-- Content Grid -->
        <div class="content-grid">

            <!-- Main Featured Article -->
            <section class="featured-section">
                <div class="section-header">
                    <span class="line"></span>
                    <h2>Article a la une</h2>
                </div>

                <article class="featured-article">
                    <x-card-article :article="$recents[0]" /> {{-- first most viewed article --}}
                </article>
            </section>

            <!-- Sidebar -->
            <aside class="sidebar-section">
                <div class="section-header">
                    <span class="line"></span>
                    <h2>À lire aussi</h2>
                </div>

                <div class="sidebar-articles">
                    @foreach ($recents->slice(1) as $article)
                        {{-- all articles from the second  --}}
                        <x-card-article :article="$article" />
                    @endforeach
                </div>
            </aside>
        </div>

        <!-- Most Viewed Section -->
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

        @auth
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
        @endauth
    @endif
@endsection
