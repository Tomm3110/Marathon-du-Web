@extends("layout.app")

@section('contenu')
    <div>
        <h1>Modifier mon profil</h1>

        <form action="{{ route('user.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label for="name">Nom d'utilisateur :</label>
                <input type="text" name="name" id="name"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email">Adresse Email :</label>
                <input type="email" name="email" id="email"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="avatar-edit-section">
                <label for="avatar">Photo de profil :</label>
                <div class="avatar-edit-container">
                    @if($user->avatar)
                        <div class="avatar-preview">
                            <img src="{{ asset($user->avatar) }}" alt="Avatar actuel">
                        </div>
                    @endif
                    <div class="avatar-input-wrapper">
                        <input type="file" name="avatar" id="avatar" accept="image/*">
                    </div>
                </div>
                @error('avatar')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <hr>
            <p>Laissez les champs ci-dessous vides si vous ne voulez pas changer de mot de passe.</p>

            <div class="mb-3">
                <label for="password">Nouveau mot de passe :</label>
                <input type="password" name="password" id="password">
                @error('password')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirmer le mot de passe :</label>
                <input type="password" name="password_confirmation" id="password_confirmation">
            </div>

            <button type="submit">Enregistrer les modifications</button>
            <a href="{{ route('user.show', $user) }}">Annuler</a>
        </form>
    </div>
@endsection