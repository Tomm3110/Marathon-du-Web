@extends("layout.app")

@section('contenu')

<main class="main-content">
    <video class="auth-video-bg" autoplay loop muted playsinline>
        <source src="{{ asset('images/Vidéo_en_boucle_infinie_générée.mp4') }}" type="video/mp4">
    </video>

    <form action="{{route("login")}}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email" /><br />
        <input type="password" name="password" required placeholder="password" /><br />
        Remember me<input type="checkbox" name="remember"   /><br />
        <input type="submit" /><br />
    </form>
    <div class="inscription-section">
        <p>Pas encore inscrit ?</p>
        <a href="{{ route('register') }}">
            <button type="button">S'inscrire</button>
        </a>
    </div>
</main>

@endsection