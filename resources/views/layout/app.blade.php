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
                <a href="{{ route('homepage') }}" class="nav-link">
                    <img src="{{ Vite::asset('resources/images/logo.jpg') }}" alt="Logo">
                </a>
            </div>
        </div>

        <nav class="nav-links">
            <a href="{{ route('homepage') }}" class="nav-link">Accueil</a>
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
        @yield("contenu")
    </main>

    <footer>
        IUT de Lens
    </footer>
</body>
</html>
