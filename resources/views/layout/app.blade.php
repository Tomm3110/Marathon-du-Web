<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Page en cours"}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image" href="{{Vite::asset('resources/images/logo.jpg')}}">

@vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <div class="logo-circle">
                <img src="{{ Vite::asset('resources/images/logo.jpg') }}" alt="Logo">
            </div>
        </div>
        
        <div class="search-bar">
            <i class='bx bx-search'></i>
            <input type="text" placeholder="Recherche">
        </div>

        <nav class="nav-links">
            <a href="{{ route('homepage') }}" class="nav-link">Accueil</a>
            <a href="#" class="nav-link custom-bold">Articles</a>
            <a href="{{route('user.dashboard')}}" class="nav-link">Mon Profil</a>
            @auth
                {{ Auth::user()->name }}
                <a href="{{route("logout")}}"
                   onclick="document.getElementById('logout').submit(); return false;">Logout</a>
                <form id="logout" action="{{route("logout")}}" method="post">
                    @csrf
                </form>
            @else
                <a href="{{ route('register') }}" class="btn btn-secondary">S'inscrire</a>
                <a href="{{ route('login') }}" class="btn btn-secondary">S'identifier</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield("contenu")
    </main>

    <footer>
        IUT de Lens
    </footer>
</body>
</html>
