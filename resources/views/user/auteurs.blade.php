@extends('layout.app')

@section('contenu')

<h1>Auteurs</h1>

<div>
	@foreach($users as $auteur)
		<h2>{{ "@".$auteur->name }}</h2>
		<div>
			@foreach($auteur->mesArticles as $article)
				<x-card-article :article="$article"/>
			@endforeach
		</div><hr>
	@endforeach
</div>