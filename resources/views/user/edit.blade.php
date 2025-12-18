@extends("layout.app")

@section('contenu')
    <div class="container">
        <h1>Modifier mon profil</h1>

        <form action="{{ route('user.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nom d'utilisateur :</label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email :</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="avatar" class="form-label">Photo de profil :</label>
                <br>
                @if($user->avatar)
                    <img src="{{ asset($user->avatar) }}" alt="Avatar actuel" width="100" class="mb-2">
                @endif
                <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
                @error('avatar')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <hr>
            <p class="text-muted">Laissez les champs ci-dessous vides si vous ne voulez pas changer de mot de passe.</p>

            <div class="mb-3">
                <label for="password" class="form-label">Nouveau mot de passe :</label>
                <input type="password" name="password" id="password" class="form-control">
                @error('password')
                <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe :</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('user.show', $user) }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection