@php use App\Models\Article;
     use App\Models\Avis;
@endphp
@extends("layout.app")

@section('contenu')

<article class="article-detail">
    
    @if(session('success'))
        <div class="success-alert">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @auth
        @if(Auth::id() === $article->user_id && !$article->en_ligne)
            <div class="draft-alert">
                <div class="draft-content">
                    <strong>Cet article est un Brouillon.</strong> Vous seul pouvez le voir.
                </div>
                <form action="{{ route('article.activer', $article) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-publish">
                        Publier maintenant
                    </button>
                </form>
            </div>
        @endif
    @endauth

    <!-- Hero Section -->
    @if($article->image)
        <div class="article-hero">
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
            <div class="hero-overlay"></div>
        </div>
    @endif

    <!-- Article Header -->
    <div class="article-header">
        <h1 class="article-title">{{ $article->titre }}</h1>
        
        <div class="article-meta-bar">
            <div class="meta-item">
                <span>{{ $article->editeur->name }}</span>
            </div>
            
            @if($article->created_at != $article->updated_at)
                <div class="meta-item">
                    <span>Modifié le {{ $article->updated_at->format('d/m/Y') }}</span>
                </div>
            @endif
            
            <div class="meta-item">
                <span>{{ $article->nb_vues }} vues</span>
            </div>
            
            <div class="meta-item">
                <span>{{ $article->rythme->texte ?? 'N/A' }}</span>
            </div>
            
            <div class="meta-item">
                <span>{{ $article->accessibilite->texte ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Audio Player -->
    @if($article->media)
        <div class="article-audio">
            <audio controls class="audio-player">
                <source src="{{ asset($article->media) }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l'élément audio.
            </audio>
        </div>
    @endif

    <!-- Article Content -->
    <div class="article-content">
        <section class="content-section">
            <h2 class="section-title">Résumé</h2>
            <p class="article-resume">{{ $article->resume }}</p>
        </section>

        <section class="content-section">
            <h2 class="section-title">Contenu</h2>
            <div class="article-text">{{ $article->texte }}</div>
        </section>
    </div>

    <!-- Like/Dislike Section -->
    <div class="article-actions">
        <h3 class="actions-title">Avez-vous aimé cet article ?</h3>
        
        @auth
            @php
                $currentUser = $article->likes->where('id', Auth::id())->first();
                $voteValue = $currentUser ? $currentUser->pivot->nature : null;
            @endphp
            
            <div class="vote-buttons">
                <form action="{{ route('article.like', $article) }}" method="POST">
                    @csrf
                    <input type="hidden" name="is_like" value="1">
                    <button type="submit" class="btn-vote btn-like {{ $voteValue === 1 ? 'active' : '' }}">
                        <span>J'aime</span>
                        <span class="vote-count">{{ $article->likes->where('pivot.nature', 1)->count() }}</span>
                    </button>
                </form>
                
                <form action="{{ route('article.like', $article) }}" method="POST">
                    @csrf
                    <input type="hidden" name="is_like" value="0">
                    <button type="submit" class="btn-vote btn-dislike {{ $voteValue === 0 ? 'active' : '' }}">
                        <span>J'aime pas</span>
                        <span class="vote-count">{{ $article->likes->where('pivot.nature', 0)->count() }}</span>
                    </button>
                </form>
            </div>
        @else
            <p class="login-prompt">
                <a href="{{ route('login') }}" class="login-link">Connectez-vous</a> pour voter.
            </p>
        @endauth
    </div>

    <!-- Comments Section -->
    <div class="comments-section">
        <h2 class="section-title">
            Commentaires 
            <span class="comment-count">({{ $article->avis->count() }})</span>
        </h2>

        @if($article->avis->count() > 0)
            <div class="comments-list">
                @foreach($article->avis as $commentaire)
                    <div class="comment-card">
                        <div class="comment-header">
                            <span class="comment-author">{{ $commentaire->user->name }}</span>
                            <span class="comment-date">{{ $commentaire->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="comment-content">{{ $commentaire->contenu }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="no-comments">Aucun commentaire pour le moment. Soyez le premier à commenter !</p>
        @endif

        @auth
            <div class="comment-form">
                <h3 class="form-title">Ajouter un commentaire</h3>
                <form action="{{ route('avis.store', $article) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <textarea name="contenu" id="contenu" rows="4" class="form-textarea" 
                                  placeholder="Partagez votre avis..." required></textarea>
                        @error('contenu')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn-submit-comment">Envoyer le commentaire</button>
                </form>
            </div>
        @else
            <p class="login-prompt">
                <a href="{{ route('login') }}" class="login-link">Connectez-vous</a> pour commenter.
            </p>
        @endauth
    </div>

    <!-- Action Buttons -->
    <div class="article-bottom-actions">
        <a href="{{ route('article.export', $article) }}" class="btn-action btn-export">
            <span>Exporter en .md</span>
        </a>
        
        <a href="{{ route('homepage') }}" class="btn-action btn-home">
            <span>Retour à l'accueil</span>
        </a>
    </div>

</article>

@endsection