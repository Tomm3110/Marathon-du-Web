@props(['commentaire'])

<div>
    <p>
        <strong>{{ $commentaire->user->name }}</strong> - 
        <small>{{ $commentaire->created_at->format('d/m/Y H:i') }}</small>
    </p>
    <p>{{ $commentaire->contenu }}</p>
    <hr>
</div>
