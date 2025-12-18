<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>404</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/404.css", 'resources/js/app.js'])
</head>
<body>
<main>
    <div class="video-bg">
    <video autoplay muted loop playsinline>
        <source src="{{asset('/images/error404.mp4') }}" type="video/mp4">
        <!-- fallback -->
    </video>
</div>

<div class="content-404">
    <a href="/">Retour à l’accueil</a>
</div>
</main>

</body>
</html>
