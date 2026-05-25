{{-- Página de error 404 - recurso no encontrado --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página no encontrada</title>
    <meta http-equiv="refresh" content="3;url=/">
    <script>
        setTimeout(() => { window.location.href = '/'; }, 3000);
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: ui-sans-serif, system-ui, sans-serif;
            background: #111827;
            color: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 1rem;
        }
        .container { max-width: 400px; }
        .code { font-size: 5rem; font-weight: 800; color: #ca9a3c; line-height: 1; }
        h1 { font-size: 1.25rem; font-weight: 600; margin-top: 0.75rem; color: #f3f4f6; }
        p { font-size: 0.9rem; color: #9ca3af; margin-top: 0.5rem; }
        a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.6rem 1.5rem;
            background: #ca9a3c;
            color: #fff;
            font-weight: 600;
            border-radius: 0.75rem;
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">404</div>
        <h1>Página no encontrada</h1>
        <p>Serás redirigido al inicio en unos segundos...</p>
        <a href="/">Volver al inicio</a>
    </div>
</body>
</html>
