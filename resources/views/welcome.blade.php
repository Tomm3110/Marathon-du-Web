@extends('layout.app')

@section('contenu')

    <h1>Rechercher un article</h1>

    <div>
        <a href="{{ route('article.create') }}" title="creer">
            + créer article
        </a>
    </div>

    <form action="{{ route('homepage') }}" method="GET">

        <label for="search">Mots-clés :</label>
        <input type="text"
               name="search"
               id="search"
               value="{{ request('search') }}"
               placeholder="Ex: Titre, résumé...">

        <label for="rythme">Rythme :</label>
        <select name="rythme_id" id="rythme">
            <option value="">-- Tous les rythmes --</option>
            @foreach($rythmes as $rythme)
                <option value="{{ $rythme->id }}" {{ request('rythme_id') == $rythme->id ? 'selected' : '' }}>
                    {{ $rythme->texte }}
                </option>
            @endforeach
        </select>

        <label for="access">Accessibilité :</label>
        <select name="accessibilite_id" id="access">
            <option value="">-- Toutes --</option>
            @foreach($accessibilites as $access)
                <option value="{{ $access->id }}" {{ request('accessibilite_id') == $access->id ? 'selected' : '' }}>
                    {{ $access->texte }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>

        @if(request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))
            <a href="{{ route('homepage') }}" title="Réinitialiser">
                [X] Effacer les filtres
            </a>
        @endif

    </form>

    <hr>

    @if(request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))

        <h2>Résultats de la recherche</h2>

        @if($articlesFiltrés->isEmpty())
            <p>Aucun article ne correspond à vos critères.</p>
        @else
            @foreach($articlesFiltrés as $article)
                <x-card-article :article="$article" />
            @endforeach
        @endif

    @else
        <h2>Les derniers articles</h2>
        @foreach($recents as $article)
            <x-card-article :article="$article" />
        @endforeach

        <hr>

        <h2>Les plus populaires</h2>
        @foreach($populaires as $article)
            <x-card-article :article="$article" />
        @endforeach

        @auth
            <h2>Vos articles</h2>
            @foreach($articleUtilisateur as $article)
                <x-card-article :article="$article" />
            @endforeach
        @endauth

    @endif

@endsection