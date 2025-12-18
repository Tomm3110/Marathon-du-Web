<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 - Mauvaise Fréquence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;900&family=Outfit:wght@300&display=swap" rel="stylesheet">

    @vite(['resources/css/erreur-404.css'])
</head>
<body>

<div class="spotlight-container">
    <div class="light-cone"></div>
</div>

<div class="content">
    <h1 class="silver-glitch">404</h1>

    <p class="message">Signal Perdu</p>

    <a href="{{ route('homepage') }}" class="btn-silver">
        Relancer la piste
    </a>
</div>

</body>
</html>