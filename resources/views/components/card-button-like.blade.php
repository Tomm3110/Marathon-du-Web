<div class="like-card">
    <h3>Avez-vous aimé cet article ?</h3>

    @auth
        <div class="vote-actions">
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
        <p>Connectez-vous pour voter.</p>
    @endauth

    <div class="vote-counts">
        <div><strong>{{ $likesCount }}</strong> J'aime</div>
        <div><strong>{{ $dislikesCount }}</strong> J'aime pas</div>
    </div>
</div>