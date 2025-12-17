@extends("layout.app")

@section('contenu')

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
@endsection