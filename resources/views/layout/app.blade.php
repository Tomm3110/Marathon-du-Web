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
            <a href="{{ route('auteurs') }}" class="nav-link">Auteurs</a>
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
            <div class="footer-bottom">
                <p class="footer-copyright">© 2025 DISCOVERIES. Tous droits réservés.</p>
                <div class="footer-bottom-links">
                    <a href="#" class="footer-link-small">Conditions d'utilisation</a>
                    <span class="footer-separator">•</span>
                    <a href="#" class="footer-link-small">Politique de cookies</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
