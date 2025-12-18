<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Page en cours"}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image" href="{{Vite::asset('resources/images/logo.jpg')}}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

@vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <a href="{{ route('homepage') }}" class="logo">
            <div class="logo-circle">
                <img src="{{ asset('images/logo-disco.png') }}" alt="Logo">
            </div>
        </a>
        
        </div>

        <nav class="nav-links">
            <a href="{{ route('homepage') }}" class="nav-link">Accueil</a>
            <a href="{{ route('contact') }}" class="nav-link">Contact</a>
        @auth
                {{ Auth::user()->name }}
                <a href="{{route("logout")}}"
                   onclick="document.getElementById('logout').submit(); return false;">Logout</a>
                <form id="logout" action="{{route("logout")}}" method="post">
                    @csrf
                </form>
                <a href="{{route('user.dashboard')}}" class="nav-link"><img src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="profile"></a>
            @else
                <a href="{{ route('register') }}" class="btn btn-secondary">S'inscrire</a>
                <a href="{{ route('login') }}" class="btn btn-secondary">S'identifier</a>
            @endauth
        </nav>
    </header>

    <main>
        @if(request()->routeIs('article.create') || request()->routeIs('user.edit'))
            <video class="create-video-bg" autoplay loop muted playsinline>
                <source src="{{ asset('images/Vidéo_en_boucle_infinie_générée.mp4') }}" type="video/mp4">
            </video>
        @endif
        @yield("contenu")
    </main>

     <!-- Footer -->
    <footer class="footer">
        <div class="container-fluid">
            <div class="footer-content">
                <div class="footer-main">
                    <!-- Logo & Description -->
                    <div class="footer-column footer-brand">
                        <div class="footer-logo">
                           <a href="{{ route('homepage') }}" class="logo">
            <div class="logo-circle">
                <img src="{{ asset('images/logo-disco.png') }}" alt="Logo">
            </div>
        </a>
                        </div>
                        <p class="footer-description">Votre source d'inspiration pour tout ce qui touche à la culture
                            disco, la musique et les événements.</p>
                        <div class="footer-social">
                            <a href="#" class="social-link" aria-label="Facebook">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Twitter">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                            <a href="#" class="social-link" aria-label="Instagram">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="footer-column">
                        <h4 class="footer-title">Navigation</h4>
                        <ul class="footer-list">
                            <li><a href="{{ route("homepage") }}" class="footer-link">Accueil</a></li>
                            <li><a href="{{ route("contact") }}" class="footer-link">Contact</a></li>
                            <li><a href="{{ route("user.dashboard") }}" class="footer-link">Profile</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="footer-bottom">
                    <p class="footer-copyright">© 2025 DISCOVERIES. Tous droits réservés.</p>
                    <div class="footer-bottom-links">
                        <a href="#" class="footer-link-small">Conditions d'utilisation</a>
                        <span class="footer-separator">•</span>
                        <a href="#" class="footer-link-small">Politique de cookies</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
