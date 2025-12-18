@extends("layout.app")

@section('contenu')

<main class="main-content">
    <video class="auth-video-bg" autoplay loop muted playsinline>
        <source src="{{ asset('images/Vidéo_en_boucle_infinie_générée.mp4') }}" type="video/mp4">
    </video>
    
    <div class="container">
        <div class="register-container">
            <div class="register-card">
                <h1 class="register-title">S'inscrire</h1>

                <form class="register-form" action="{{route("register")}}" method="post">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" id="name" name="name" class="form-input" 
                               placeholder="Votre nom complet" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input" 
                               placeholder="votre@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-input"
                               placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="form-input" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-submit">
                        S'inscrire
                    </button>
                </form>

                <div class="register-footer">
                    <p class="footer-text">
                        Déjà un compte ?
                        <a href="{{route("login")}}" class="footer-link">Connectez-vous</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
