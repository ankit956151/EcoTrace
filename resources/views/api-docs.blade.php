<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>EcoTrace API Documentation</title>
    <link rel="stylesheet" href="{{ asset('vendor/swagger/swagger-ui.css') }}">
    <style>
        html, body { height: 100%; margin: 0; }
        body { background: #fafafa; }
        .swagger-fallback { display: none; padding: 1.5rem; font-family: system-ui, sans-serif; }
        .no-js .swagger-fallback { display: block; }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>
    <noscript>
        <div class="swagger-fallback">
            Swagger UI needs JavaScript. Open the
            <a href="{{ route('api.docs.openapi') }}">raw OpenAPI JSON</a>
            instead.
        </div>
    </noscript>

    <script src="{{ asset('vendor/swagger/swagger-ui-bundle.js') }}"></script>
    <script src="{{ asset('vendor/swagger/swagger-ui-standalone-preset.js') }}"></script>
    <script>
        window.onload = function () {
            window.ui = SwaggerUIBundle({
                url: @json(route('api.docs.openapi')),
                dom_id: '#swagger-ui',
                deepLinking: true,
                displayRequestDuration: true,
                persistAuthorization: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                layout: 'StandaloneLayout'
            });
        };
    </script>
</body>
</html>
