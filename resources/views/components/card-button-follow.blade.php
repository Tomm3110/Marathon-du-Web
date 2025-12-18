@props(['user'])

@auth
    @if(auth()->id() !== $user->id)
        <form action="{{ route('user.follow', $user) }}" method="POST">
            @csrf
            
            @if(auth()->user()->suivis->contains($user->id))
                <button type="submit" class="btn-follow-premium is-following">Ne plus suivre</button>
            @else
                <button type="submit" class="btn-follow-premium">Suivre</button>
            @endif
        </form>
    @endif
@else
    <p>Connectez-vous pour suivre cet utilisateur</p>
@endauth