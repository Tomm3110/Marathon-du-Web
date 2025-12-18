<div class="like-card">
    <h3>Avez-vous aimé cet article ?</h3>

    @auth
        <div class="vote-actions">
            <form action="{{ route('article.like', $article) }}" method="POST">
                @csrf
                <input type="hidden" name="is_like" value="1">
                <button type="submit" class="btn-vote-premium {{ $voteValue === 1 ? 'active-like' : '' }}">
                    J'aime
                </button>
            </form>

            <form action="{{ route('article.like', $article) }}" method="POST">
                @csrf
                <input type="hidden" name="is_like" value="0">
                <button type="submit" class="btn-vote-premium {{ $voteValue === 0 ? 'active-dislike' : '' }}">
                    J'aime pas
                </button>
            </form>
        </div>
    @else
        <p>Connectez-vous pour voter.</p>
    @endauth

    <div class="vote-counts">
        <div><strong>{{ $likesCount }}</strong> J'aime</div>
        <div><strong>{{ $dislikesCount }}</strong> J'aime pas</div>
    </div>
</div>