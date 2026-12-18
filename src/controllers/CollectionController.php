<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\CollectionModel;
use App\models\JeuModel;
use App\utils\ViewRenderer;

class CollectionController
{
    private CollectionModel $collectionModel;
    private JeuModel $jeuModel;
    private ViewRenderer $renderer;

    public function __construct(CollectionModel $collectionModel, JeuModel $jeuModel, ViewRenderer $renderer)
    {
        $this->collectionModel = $collectionModel;
        $this->jeuModel = $jeuModel;
        $this->renderer = $renderer;
    }

    public function add(): void
    {
        AuthController::requireAuth();

        $rawId = $_POST["jeu_id"] ?? $_GET['id'] ?? ""; 
        $jeuId = ctype_digit((string) $rawId) ? (int) $rawId : 0;

        $from = (string) ($_POST["jeu_id"] ?? $_GET["id"] ?? "home");
        $redirectTo = ($from === "detail" && $jeuId > 0) 
            ? 'index.php?page=jeu_detail&id=' . $jeuId
            : 'index.php?page=home';

        if ($jeuId <= 0 || $this->jeuModel->readById($jeuId) === null) {
            header('Location: index.php?page=home');
            exit;
        }

        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if ($userId > 0) {
            $this->collectionModel->addGame($userId, $jeuId);
        }

        header('Location: ' . $redirectTo);
        exit;
    }

    public function myCollection(): string
    {
        AuthController::requireAuth();

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $pseudo = (string) ($_SESSION['user']['pseudo'] ?? 'Joueur');

        $jeux = $userId > 0 ? $this->collectionModel->getOwnedGamesWithStats($userId) : [];
        $stats = $userId > 0
            ? $this->collectionModel->getUserCollectionStats($userId)
            : ['nb_extensions' => 0, 'nb_parties' => 0, 'nb_memos' => 0];

        return $this->renderer->render('collection', [
            'pseudo'       => $pseudo,
            'jeux'         => $jeux,
            'nbJeux'       => count($jeux),
            'nbExtensions' => $stats['nb_extensions'],
            'nbParties'    => $stats['nb_parties'],
            'nbMemos'      => $stats['nb_memos'],
        ]);
    }

    public function remove(): never
    {
        AuthController::requireAuth();

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $jeuId = isset($_POST['jeu_id']) && ctype_digit((string) $_POST['jeu_id']) ? (int) $_POST['jeu_id'] : 0;
        $from = (string) ($_POST['from'] ?? 'detail');

        if ($userId > 0 && $jeuId > 0) {
            $this->collectionModel->removeGame($userId, $jeuId);
        }

        if ($from === 'collection') {
            header('Location: index.php?page=collection');
        } else if ($from === 'home'){
            header('Location: index.php?page=home');
        } else {
            header('Location: index.php?page=jeu_detail&id=' . $jeuId);
        }
        exit;
    }
}