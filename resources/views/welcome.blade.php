<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Discoveries</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="antialiased">
    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">
            <div class="logo-circle">
                <img src="https://via.placeholder.com/40" alt="Logo">
            </div>
        </div>
        
        <div class="search-bar">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Recherche">
        </div>

        <nav class="nav-links">
            <a href="#" class="nav-link">Accueil</a>
            <a href="#" class="nav-link custom-bold">Articles</a>
            <a href="#" class="btn btn-secondary">S'inscrire</a>
            <a href="#" class="btn btn-secondary">S'identifier</a>
            <a href="#" class="user-icon">👤</a>
        </nav>
    </header>

    <main>
        <!-- Title -->
        <h1 class="main-title">DISCOVERIES</h1>

        <!-- Content Grid -->
        <div class="content-grid">
            
            <!-- Main Featured Article -->
            <section class="featured-section">
                <div class="section-header">
                    <span class="line"></span>
                    <h2>Article a la une</h2>
                </div>

                <article class="featured-article">
                    <h3>L'Empire du 120 BPM : Pourquoi le Disco est la Racine de notre Modernité</h3>
                    <div class="article-meta">
                        Par Sweety Lana • MISE A JOUR LE 17 DECEMBRE 2025
                    </div>
                    
                    <div class="featured-image">
                       <!-- Using a similar disco/club placeholder -->
                       <img src="https://images.unsplash.com/photo-1545128485-c400e7702796?q=80&w=2940&auto=format&fit=crop" alt="Disco Club">
                    </div>

                    <p class="article-excerpt">
                        On a trop souvent réduit le Disco à une simple excentricité de l'histoire, un amas de paillettes et de stéréotypes kitsch...
                    </p>

                    <a href="#" class="read-more">Continuer vers la suite ➝</a>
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

    </main>

    <footer>
        <!-- Footer content if needed, kept minimal as per image -->
    </footer>
</body>
</html>