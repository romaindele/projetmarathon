<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Page en cours' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<x-header />
<x-nav />
<main>
    {{ $slot }}
</main>
<x-footer />
</body>
</html>
