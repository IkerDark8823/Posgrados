<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi App con Bootstrap</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Mi App</a>
    </div>
</nav>

<main class="container mt-5">
    <h1>¡Bootstrap está funcionando!</h1>
    <p class="lead">Si ves una barra de navegación oscura arriba y este texto tiene un estilo diferente, lo lograste.</p>

    <button class="btn btn-primary btn-lg">Este es un Botón de Bootstrap</button>

    <div class="alert alert-success mt-4" role="alert">
        ¡Esto es una alerta de Bootstrap!
    </div>
</main>

</body>
</html>
