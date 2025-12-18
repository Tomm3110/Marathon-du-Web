@extends('layout.app')

@section('contenu')
    <h1>Auteurs</h1>

    <form action="{{ route('auteurs') }}" method="GET">
        {{-- Recherche Nom --}}
        <input type="text" name="search_user" value="{{ request('search_user') }}" placeholder="Nom d'un auteur...">

        {{-- Dropdown Accessibilité --}}
        <div>
            <label>Accessibilité</label>
            <select name="accessibilite_id">
                <option value="">Toutes</option>
                @foreach ($accessibilites as $opt)
                    <option value="{{ $opt->id }}" {{ request('accessibilite_id') == $opt->id ? 'selected' : '' }}>
                        {{ $opt->texte }}</option>
                @endforeach
            </select>
        </div>

        {{-- Dropdown Rythme --}}
        <div>
            <label>Rythme</label>
            <select name="rythme_id">
                <option value="">Tous</option>
                @foreach ($rythmes as $opt)
                    <option value="{{ $opt->id }}" {{ request('rythme_id') == $opt->id ? 'selected' : '' }}>
                        {{ $opt->texte }}</option>
                @endforeach
            </select>
        </div>

        {{-- Dropdown Conclusion --}}
        <div>
            <label>Conclusion</label>
            <select name="conclusion_id">
                <option value="">Toutes</option>
                @foreach ($conclusions as $opt)
                    <option value="{{ $opt->id }}" {{ request('conclusion_id') == $opt->id ? 'selected' : '' }}>
                        {{ $opt->texte }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit">
            Filtrer
        </button>

        @if (request()->hasAny(['search', 'rythme_id', 'accessibilite_id']))
            <a href="{{ route('homepage') }}" title="Réinitialiser">
                [X] Effacer les filtres
            </a>
        @endif
    </form>

    <div>
        @foreach ($users as $auteur)
            <h2>{{ '@' . $auteur->name }}</h2> {{-- TODO : add a user component instead of @username --}}
            <div>
                @foreach ($auteur->mesArticles as $article)
                    <x-card-article :article="$article" />
                @endforeach
            </div>
            <hr>
        @endforeach
    </div>
@endsection
