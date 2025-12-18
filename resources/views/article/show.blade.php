@php use App\Models\Article;
     use App\Models\Avis;
@endphp
@extends("layout.app")

@section('contenu')

<div class="account-container">
    <article class="article-detail">
        
        @if(session('success'))
            <div class="success-alert glass-card">
                <span>{{ session('success') }}</span>
            </div>
        @endif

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
                    <span class="meta-label">Auteur</span>
                    <span class="meta-value">{{ $article->editeur->name }}</span>
                </div>
                
                @if($article->created_at != $article->updated_at)
                    <div class="meta-item">
                        <span class="meta-label">Modifié le</span>
                        <span class="meta-value">{{ $article->updated_at->format('d/m/Y') }}</span>
                    </div>
                @endif
                
                <div class="meta-item">
                    <span class="meta-label">Vues</span>
                    <span class="meta-value">{{ $article->nb_vues }}</span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">Rythme</span>
                    <span class="meta-value">{{ $article->rythme->texte ?? 'N/A' }}</span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">Accessibilité</span>
                    <span class="meta-value">{{ $article->accessibilite->texte ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Article Content Grid -->
        <div class="article-main-grid">
            <div class="article-body-column">
                <div class="glass-card article-card">
                    <h2 class="section-title">Résumé</h2>
                    @if($article->media)
                        <div class="audio-container">
                            <audio controls src="{{ asset($article->media)}}" class="premium-audio"></audio>
                        </div>
                    @endif
                    <p class="article-resume">{{ $article->resume }}</p>
                    
                    <div class="divider"></div>

                    <h2 class="section-title">Contenu</h2>
                    <div class="article-text">
                        {{ $article->texte }}
                    </div>
                </div>

                <!-- Actions Bar -->
                <div class="article-actions-bar">
                    <x-card-button-like :article="$article" />
                    
                    <a href="{{ route('article.export', $article) }}" class="btn-premium btn-premium-outline">
                        Exporter en .md
                    </a>
                </div>

                <!-- Comments Section -->
                <section class="comments-section glass-card">
                    <h2 class="section-title">Commentaires ({{ $article->avis->count() }})</h2>

                    @if($article->avis->count() > 0)
                        <div class="comments-list">
                            @foreach($article->avis as $commentaire)
                                <x-card-commentaire :commentaire="$commentaire" />
                            @endforeach
                        </div>
                    @else
                        <p class="no-comments">Aucun commentaire pour le moment. Soyez le premier à partager votre avis !</p>
                    @endif

                    <div class="divider"></div>

                    @auth
                        <div class="comment-form-container">
                            <h3 class="form-title">Ajouter un commentaire</h3>
                            <form action="{{ route('avis.store', $article) }}" method="POST" class="premium-form">
                                @csrf
                                <div class="form-group">
                                    <textarea name="contenu" id="contenu" rows="4" placeholder="Votre commentaire..." required></textarea>
                                    @error('contenu')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="btn-premium btn-premium-primary">Envoyer le commentaire</button>
                            </form>
                        </div>
                    @else
                        <div class="auth-prompt">
                            <p>Vous devez être <a href="{{ route('login') }}">connecté</a> pour commenter.</p>
                        </div>
                    @endauth
                </section>
            </div>

            <!-- Sidebar / Meta -->
            <aside class="article-sidebar">
                @auth
                    @if(Auth::id() === $article->user_id && !$article->en_ligne)
                        <div class="glass-card draft-sidebar-alert">
                            <h3>Articles en Brouillon</h3>
                            <p>Cet article n'est pas encore visible par le public.</p>
                            <form action="{{ route('article.activer', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-premium btn-premium-primary w-100">
                                    Publier maintenant
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth

                <div class="back-navigation">
                    <a href="{{ url()->previous() }}" class="btn-premium btn-premium-outline w-100">
                        Retour
                    </a>
                </div>
            </aside>
        </div>

    </article>
</div>

@endsection