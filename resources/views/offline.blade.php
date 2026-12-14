<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Sin conexión - Control Escolar</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'figtree', sans-serif;
                background: #f1f5f9;
                color: #334155;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                padding: 1rem;
            }
            .offline-card {
                background: #ffffff;
                border-radius: 1rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
                padding: 2.5rem;
                text-align: center;
                max-width: 400px;
                width: 100%;
            }
            .offline-icon {
                font-size: 4rem;
                margin-bottom: 1rem;
                display: block;
            }
            h1 {
                color: #1e293b;
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
            }
            p {
                color: #64748b;
                font-size: 1rem;
                line-height: 1.5;
                margin-bottom: 1.5rem;
            }
            .btn-retry {
                background: #4f46e5;
                color: #ffffff;
                border: none;
                padding: 0.75rem 1.5rem;
                border-radius: 0.5rem;
                font-size: 1rem;
                font-weight: 500;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: background 0.2s;
            }
            .btn-retry:hover {
                background: #4338ca;
            }
        </style>
    </head>
    <body>
        <div class="offline-card">
            <span class="offline-icon">📴</span>
            <h1>Sin conexión</h1>
            <p>No hay conexión temporal con el servidor local. Verifica tu conexión a la red Wi-Fi de la escuela e intenta nuevamente.</p>
            <button class="btn-retry" onclick="window.location.reload()">Reintentar</button>
        </div>

        <script>
            // Intentar reconectar automáticamente cada 10 segundos
            let retryInterval;
            function checkConnection() {
                fetch(window.location.href, { method: 'HEAD', cache: 'no-cache' })
                    .then(() => {
                        window.location.reload();
                    })
                    .catch(() => {
                        // Sigue sin conexión, seguir intentando
                    });
            }

            retryInterval = setInterval(checkConnection, 10000);

            // Escuchar evento online del navegador
            window.addEventListener('online', () => {
                window.location.reload();
            });
        </script>
    </body>
</html>