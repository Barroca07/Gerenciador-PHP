<?php
require 'routes.php';

$base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$request_uri = $_SERVER['REQUEST_URI'];
$uri = parse_url($request_uri, PHP_URL_PATH);

// Remove o caminho base da URI para funcionar em subpastas
if ($base_path !== '' && strpos($uri, $base_path) === 0) {
    $uri = substr($uri, strlen($base_path));
}

$baseUrl = $base_path ?: '';
define('BASE_URL', $baseUrl);

if ($uri == '' || $uri == '/') {
    index();
}


// adicionar
elseif ($uri == '/adicionar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    adicionar();
}

// toggle
elseif (preg_match('#^/toggle/(\d+)$#', $uri, $matches)) {
    toggle($matches[1]);
}

// remover
elseif (preg_match('#^/remover/(\d+)$#', $uri, $matches)) {
    remover($matches[1]);
}

// editar
elseif (preg_match('#^/editar/(\d+)$#', $uri, $matches)) {
    editar($matches[1]);
}

// teste
elseif ($uri == '/teste') {
    teste();
}

else {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>404 - Página não encontrada</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="/public/css/style.css">
    </head>
    <body class="bg-light">
        <div class="error-404">
            <h1>404</h1>
            <p style="font-size: 1.1rem; font-weight: 500;">Página não encontrada</p>
            <a href="/" style="
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                margin-top: 1rem;
                padding: 0.75rem 1.5rem;
                background: linear-gradient(135deg, #7c3aed, #6d28d9);
                color: white;
                text-decoration: none;
                border-radius: 12px;
                font-family: 'Inter', sans-serif;
                font-weight: 600;
                font-size: 0.9rem;
                transition: all 0.3s ease;
                box-shadow: 0 2px 12px rgba(124, 58, 237, 0.3);
            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(124, 58, 237, 0.4)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(124, 58, 237, 0.3)'">
                ← Voltar ao início
            </a>
        </div>
    </body>
    </html>
    <?php
}