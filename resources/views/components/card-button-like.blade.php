@props(['article'])

@php
    $user = auth()->user();
    $currentUser = $user ? $article->likes->where('id', $user->id)->first() : null;
    $voteValue = $currentUser ? $currentUser->pivot->nature : null;
@endphp
<div>
    <h3>Avez-vous aimé cet article ?</h3>

    @auth
        <div>
            <form action="{{ route('article.like', $article) }}" method="POST">
                @csrf
                <input type="hidden" name="is_like" value="1">
                <button type="submit"
                        style="padding: 10px; cursor: pointer;
                    {{ $voteValue === 1 ? 'background-color: #4CAF50; color: white;' : 'background-color: #f0f0f0;' }}">
                    👍 J'aime
                </button>
            </form>

            <form action="{{ route('article.like', $article) }}" method="POST">
                @csrf
                <input type="hidden" name="is_like" value="0">
                <button type="submit"
                        style="padding: 10px; cursor: pointer;
                    {{ $voteValue === 0 ? 'background-color: #f44336; color: white;' : 'background-color: #f0f0f0;' }}">
                    👎 J'aime pas
                </button>
            </form>
        </div>
    @else
        <div style="margin-bottom: 15px;">
            <p>Connectez-vous pour donner votre avis.</p>
            <a href="{{ route('login') }}">
                Se connecter
            </a>
        </div>
    @endauth

    <div>
        <div>
            <strong>{{ $article->likes->where('pivot.nature', 1)->count() }}</strong> J'aime
        </div>
        <div>
            <strong>{{ $article->likes->where('pivot.nature', 0)->count() }}</strong> J'aime pas
        </div>
    </div>
</div>