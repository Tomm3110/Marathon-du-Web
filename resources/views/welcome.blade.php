@extends("layout.app")

@section('contenu')
    <section>
        <div>
            <h2>Articles à la une</h2>
            <p>Découvrez nos dernières actualités</p>
        </div>

        <div>
            @foreach ($articles as $article)
                <x-card-article :article="$article" />
            @endforeach
        </div>
    </section>
@endsection