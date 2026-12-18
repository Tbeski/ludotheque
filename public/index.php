<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\utils\Database;
use App\utils\ViewRenderer;
use App\models\UtilisateurModel;
use App\models\JeuModel;
use App\models\CollectionModel;
use App\models\AvisModel;
use App\models\MemoModel;
use App\controllers\AuthController;
use App\controllers\JeuController;
use App\controllers\CollectionController;
use App\controllers\AvisController;
use App\controllers\MemoController;
use Exception;

try {
    $pdo = Database::getInstance()->getConnection();
    $renderer = new ViewRenderer();
    $userModel = new UtilisateurModel($pdo);
    $jeuModel = new JeuModel($pdo);
    $avisModel = new AvisModel($pdo);
    $memoModel = new MemoModel($pdo);
    $collectionModel = new CollectionModel($pdo);
    $authController = new AuthController($userModel, $renderer);
    $jeuController = new JeuController($jeuModel, $collectionModel, $avisModel, $memoModel, $renderer);
    $collectionController = new CollectionController($collectionModel, $jeuModel, $renderer);
    $avisController = new AvisController($avisModel, $jeuModel, $collectionModel, $renderer);
    $memoController = new MemoController($memoModel, $jeuModel, $collectionModel, $renderer);


    $page = $_GET['page'] ?? 'home';
    $method = $_SERVER["REQUEST_METHOD"] ?? "GET";

    echo match ($page) {
        'home' => $jeuController->index(),
        'login' => $method === "POST" ? $authController->login() : $authController->showLogin(),
        'register' => $method === "POST" ? $authController->register() : $authController->showRegister(),
        'logout' => $authController->logout(),
        'jeu_detail' => $jeuController->detail(),
        'collection_add' => $collectionController->add(),
        'collection' => $collectionController->myCollection(),
        'avis_save' => $method === "POST" ? $avisController->save() : $avisController->form(),
        'memo_create' => $method === "POST" ? $memoController->create() : $memoController->form(),
        'memo_detail' => $memoController->detail(),
        'jeu_create' => $method === "POST" ? $jeuController->create() : $jeuController->createForm(),
        'jeu_edit' => $method === "POST" ? $jeuController->update() : $jeuController->editForm(),
        'jeu_delete' => $method === "POST" ? $jeuController->delete() : header("Location: index.php?page=home"),
        'collection_remove' => $method === 'POST' ? $collectionController->remove() : header('Location: index.php?page=collection'),
        default => '<h1>404 - Page introuvable</h1>',
    };
} catch (Exception $e) {
    http_response_code(500);
    echo $e->getMessage();
    echo 'Erreur critique du serveur.';
}
