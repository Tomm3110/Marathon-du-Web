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

    <!-- Content Grid -->
    <div class="content-grid">
        
        <!-- Main Featured Article -->
        <section class="featured-section">
            <div class="section-header">
                <span class="line"></span>
                <h2>Article à la une</h2>
            </div>

            <article class="featured-article">
                <div class="featured-image">
                   <img src="https://images.unsplash.com/photo-1545128485-c400e7702796?q=80&w=2940&auto=format&fit=crop" alt="Disco Club">
                   <span class="article-category">ÉVÉNEMENT</span>
                </div>
                
                <div class="featured-content">
                    <h3>L'Empire du 120 BPM : Pourquoi le Disco est la Racine de notre Modernité</h3>
                    <p class="article-excerpt">
                        Par Séverin Loire - Tout a déjà été raconté sur le disco. Ou presque. DC-10 Ibiza présente Global Disco et le retour aux sources de l'histoire...
                    </p>
                </div>
            </article>
        </section>

        <!-- Sidebar -->
        <aside class="sidebar-section">
            <div class="section-header">
                <span class="line"></span>
                <h2>À lire aussi</h2>
            </div>

            <div class="sidebar-articles">
                <!-- Sidebar Item 1 -->
                <article class="sidebar-article">
                    <h4>L'Empire du 120 BPM : Pourquoi le Disco est la Racine de notre Modernité</h4>
                    <div class="article-meta-small">
                        Par Sweety Lana • MISE A JOUR LE 17 DECEMBRE 2025
                    </div>
                    <div class="sidebar-image">
                        <img src="https://images.unsplash.com/photo-1545128485-c400e7702796?q=80&w=2940&auto=format&fit=crop" alt="Disco">
                    </div>
                    <p class="sidebar-excerpt">
                        On a trop souvent réduit le Disco à une simple excentricité de l'histoire...
                    </p>
                    <a href="#" class="read-more-small">Continuer vers la suite ➝</a>
                </article>

                <!-- Sidebar Item 2 -->
                <article class="sidebar-article">
                    <h4>L'Empire du 120 BPM : Pourquoi le Disco est la Racine de notre Modernité</h4>
                    <div class="article-meta-small">
                        Par Sweety Lana • MISE A JOUR LE 17 DECEMBRE 2025
                    </div>
                    <div class="sidebar-image">
                         <img src="https://images.unsplash.com/photo-1545128485-c400e7702796?q=80&w=2940&auto=format&fit=crop" alt="Disco">
                    </div>
                    <p class="sidebar-excerpt">
                        On a trop souvent réduit le Disco à une simple excentricité de l'histoire...
                    </p>
                    <a href="#" class="read-more-small">Continuer vers la suite ➝</a>
                </article>
            </div>
        </aside>
    </div>

    <!-- Most Viewed Section -->
    <section class="most-viewed-section">
        <div class="section-header">
            <span class="line"></span>
            <h2>Les plus vues</h2>
        </div>
        
        <div class="most-viewed-grid">
           

           @foreach($populaires as $article)
           <x-card-article :article="$article" />
           @endforeach
           </div>
            @foreach($recents as $article)
           <x-card-article :article="$article" />
           @endforeach
           @auth
            
            @foreach($articleUtilisateur as $article)
           <x-card-article :article="$article" />
           @endforeach
           @endauth
        </div>

    <!-- Voir Plus -->
    <div class="voir-plus-container">
        <a href="#" class="voir-plus-btn">
            <span class="arrow-down">⌄</span> Voir plus
        </a>
    </div>
@endsection