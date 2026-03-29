<?php

require_once '../app/controllers/AssortimentController.php';

$controller = $_GET['controller'] ?? null;
$action = $_GET['action'] ?? null;

if ($controller === null) {
    ?>
    <!DOCTYPE html>
    <html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Opdracht 6 Home</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <div class="container">
            <h1>Opdracht 6 Home</h1>

            <p>
                <a class="button-link" href="?controller=assortiment">
                    Overzicht producten uit het assortiment
                </a>
            </p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

if ($controller === 'assortiment' && ($action === null || $action === 'index')) {
    $ctrl = new AssortimentController();
    $ctrl->index();
    exit;
}

if ($controller === 'assortiment' && $action === 'product') {
    $ctrl = new AssortimentController();
    $ctrl->product();
    exit;
}

if ($controller === 'assortiment' && $action === 'verwijderen') {
    $ctrl = new AssortimentController();
    $ctrl->verwijderen();
    exit;
}

http_response_code(404);
echo "Pagina niet gevonden.";