<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\JeuModel;
use App\models\CollectionModel;
use App\utils\ViewRenderer;

class JeuController
{
    private JeuModel $jeuModel;
    private CollectionModel $collectionModel;
    private ViewRenderer $renderer;

    public function __construct(JeuModel $jeuModel, CollectionModel $collectionModel, ViewRenderer $renderer)
    {
        $this->jeuModel = $jeuModel;
        $this->collectionModel = $collectionModel;
        $this->renderer = $renderer;
    }

    public function index(): string
    {
        $q = trim((string) ($_GET["q"] ?? ""));
        $jeux = $this->jeuModel->search($q);
        $collectionIds = [];

        if(AuthController::isLoggedIn()){
            $userId = (int) ($_SESSION["user"]["id"]);
            if ($userId > 0){
                $collectionIds = $this->collectionModel->getGameIdsByUser($userId);
            }
        }

        return $this->renderer->render('home', [
            "jeux" => $jeux,
            "q" => $q,
            "collectionIds" => $collectionIds,
        ]);
    }

    public function detail(): string
    {
        $id = isset($_GET["id"]) && ctype_digit((string) $_GET["id"]) ? (int) $_GET["id"] : 0;

        if ($id <= 0){
            header("Location: index.php?page=home");
            exit;
        }

        $jeu = $this->jeuModel->readById($id);

        if ($jeu === null) {
            header("Location: index.php?page=home");
            exit;
        }

        $inCollection = false;
        if (AuthController::isLoggedIn()){
            $userId = (int) ($_SESSION["user"]["id"]);
            if ($userId > 0){
                $inCollection =$this->collectionModel->hasGame($userId, $id);
            }
        }

        return $this->renderer->render("jeu_detail", [
            "jeu" => $jeu,
            "inCollection" => $inCollection,
            "extensions" => [],
            "avis" => null,
            "memos" => [],
            "parties" => [],
        ]);
    }
}
