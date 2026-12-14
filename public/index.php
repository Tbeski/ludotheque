<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\utils\Database;
use App\utils\ViewRenderer;
use App\models\ExempleModel;
use App\controllers\ExempleController;
use Exception;

try {
    $pdo = Database::getInstance()->getConnection();
    $renderer = new ViewRenderer();
    $exempleModel = new ExempleModel($pdo);
    $exempleController = new ExempleController($exempleModel, $renderer);

    $page = $_GET['page'] ?? 'home';

    echo match ($page) {
        'home' => $exempleController->index(),
        default => '<h1>404 - Page introuvable</h1>',
    };
} catch (Exception $e) {
    http_response_code(500);
    echo 'Erreur critique du serveur.';
}
