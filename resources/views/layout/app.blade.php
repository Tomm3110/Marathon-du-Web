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
    <header>
        <nav>
            <a href="{{route('accueil')}}"><img class="img-land" src="{{Vite::asset('resources/images/logo.jpg')}}" alt="Arbre"></a>
            <a href="{{route('accueil')}}">Accueil</a>
            <a href="{{route('test-vite')}}">Test Vite</a>
            <a href="#">Contact</a>

            @auth
                {{Auth::user()->name}}
                <a href="{{route("logout")}}"
                   onclick="document.getElementById('logout').submit(); return false;">Logout</a>
                <form id="logout" action="{{route("logout")}}" method="post">
                    @csrf
                </form>
            @else
                <a href="{{route("login")}}">Login</a>
                <a href="{{route("register")}}">Register</a>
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
