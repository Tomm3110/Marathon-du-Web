<div class="container dashboard-container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="profile-header">
        <div class="d-flex align-items-center">
            <img src="{{ $user->avatar }}" alt="Mon Avatar" class="avatar-lg">
            <div class="ms-3">
                <h1>Bonjour, {{ $user->name }} 👋</h1>
                <p>{{ $user->email }}</p>

                <a href="{{ route('user.edit', $user) }}" class="btn btn-outline-primary btn-sm">
                    ️ Modifier mon profil
                </a>
            </div>
        </div>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-12 mb-4">
            <h3>Mes articles en cours de rédaction</h3>
            @if($mesBrouillons->isEmpty())
                <p class="text-muted">Aucun brouillon. <a href="{{ route('article.create') }}">Écrire un article ?</a></p>
            @else
                <div class="list-group">
                    @foreach($mesBrouillons as $article)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $article->titre }}</strong>
                                <br>
                                <small class="text-muted">Modifié le {{ $article->updated_at->format('d/m/Y') }}</small>
                            </div>
                            <a href="#" class="btn btn-sm btn-primary">Modifier</a>

                            <form action="{{ route('article.activer', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">
                                    Activer
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h3>Mes Favoris</h3>
            <div class="card p-3">
                @if($mesLikes->isEmpty())
                    <p class="text-muted">Vous n'avez pas encore aimé d'articles.</p>
                @else
                    <ul class="list-unstyled">
                        @foreach($mesLikes as $like)
                            <li class="mb-2">
                                <a href="#">{{ $like->titre }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <h3>Je suis ces créateurs</h3>
            <div class="card p-3">
                @if($mesSuivis->isEmpty())
                    <p class="text-muted">Vous ne suivez personne pour l'instant.</p>
                @else
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($mesSuivis as $suivi)
                            <a href="{{ route('user.show', $suivi) }}" class="text-decoration-none">
                                <div class="badge bg-light text-dark border p-2 d-flex align-items-center">
                                    <img src="{{ $suivi->avatar }}" class="avatar-xs rounded-circle me-2" style="width:20px;">
                                    {{ $suivi->name }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>