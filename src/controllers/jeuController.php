<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\JeuModel;
use App\models\CollectionModel;
use App\models\AvisModel;
use App\models\MemoModel;
use App\utils\ViewRenderer;

class JeuController
{
    private JeuModel $jeuModel;
    private CollectionModel $collectionModel;
    private AvisModel $avisModel;
    private ViewRenderer $renderer;
    private MemoModel $memoModel;

    public function __construct(JeuModel $jeuModel, 
                                CollectionModel $collectionModel, 
                                AvisModel $avisModel, 
                                MemoModel $memoModel,
                                ViewRenderer $renderer)
    {
        $this->jeuModel = $jeuModel;
        $this->collectionModel = $collectionModel;
        $this->avisModel = $avisModel;
        $this->memoModel = $memoModel;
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

        $userId = 0;
        $inCollection = false;
        if (AuthController::isLoggedIn()){
            $userId = (int) ($_SESSION["user"]["id"]);
            if ($userId > 0){
                $inCollection =$this->collectionModel->hasGame($userId, $id);
            }
        }

        $avis = (AuthController::isLoggedIn() && $userId > 0) ? $this->avisModel->getByUserAndGame($userId, $id) : null;
        $memos = ($userId > 0) ? $this->memoModel->getByUserAndGame($userId, $id) : [];


        return $this->renderer->render("jeu_detail", [
            "jeu" => $jeu,
            "inCollection" => $inCollection,
            "extensions" => [],
            "avis" => $avis,
            "memos" => $memos,
            "parties" => [],
        ]);
    }

    private function validateJeuPost(): array
    {
        $titre = trim((string) ($_POST['titre'] ?? ''));
        $anneeRaw = trim((string) ($_POST['annee_sortie'] ?? ''));
        $dureeRaw = trim((string) ($_POST['duree_minutes'] ?? ''));
        $ageRaw = trim((string) ($_POST['age_min'] ?? ''));
        $jMinRaw = trim((string) ($_POST['joueurs_min'] ?? '1'));
        $jMaxRaw = trim((string) ($_POST['joueurs_max'] ?? ''));
        $imageUrl = trim((string) ($_POST['image_url'] ?? ''));
        $reglesUrl = trim((string) ($_POST['regles_url'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        $data = [
            'titre'         => $titre,
            'annee_sortie'  => $anneeRaw !== '' ? (int) $anneeRaw : null,
            'duree_minutes' => $dureeRaw !== '' ? (int) $dureeRaw : null,
            'age_min'       => $ageRaw !== '' ? (int) $ageRaw : null,
            'joueurs_min'   => ctype_digit($jMinRaw) ? (int) $jMinRaw : 1,
            'joueurs_max'   => ctype_digit($jMaxRaw) ? (int) $jMaxRaw : 0,
            'image_url'     => $imageUrl !== '' ? $imageUrl : null,
            'regles_url'    => $reglesUrl !== '' ? $reglesUrl : null,
            'description'   => $description !== '' ? $description : null,
        ];

        if ($titre === '') {
            return ['data' => $data, 'error' => 'Le titre du jeu est obligatoire.'];
        }
        if ($data['joueurs_min'] < 1 || $data['joueurs_max'] < $data['joueurs_min']) {
            return ['data' => $data, 'error' => 'Le nombre de joueurs max doit être supérieur ou égal au min (≥ 1).'];
        }

        return ['data' => $data, 'error' => null];
    }

    public function createForm(): string
    {
        AuthController::requireAdmin();

        return $this->renderer->render('jeu_form', [
            'mode'  => 'create',
            'jeu'   => [],
            'error' => null,
        ]);
    }

    public function create(): ?string
    {
        AuthController::requireAdmin();
        $result = $this->validateJeuPost();

        if ($result['error'] !== null) {
            return $this->renderer->render('jeu_form', [
                'mode'  => 'create',
                'jeu'   => $result['data'],
                'error' => $result['error'],
            ]);
        }

        $newId = $this->jeuModel->create($result['data']);
        header('Location: index.php?page=jeu_detail&id=' . $newId);
        exit;
    }

    public function editForm(): string
    {
        AuthController::requireAdmin();
        $id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
        $jeu = $id > 0 ? $this->jeuModel->readById($id) : null;

        if ($jeu === null) {
            header('Location: index.php?page=home');
            exit;
        }

        return $this->renderer->render('jeu_form', [
            'mode'  => 'edit',
            'jeu'   => $jeu,
            'error' => null,
        ]);
    }

    public function update(): ?string
    {
        AuthController::requireAdmin();
        $id = isset($_POST['id_jeu']) && ctype_digit((string) $_POST['id_jeu']) ? (int) $_POST['id_jeu'] : 0;

        if ($id <= 0 || $this->jeuModel->readById($id) === null) {
            header('Location: index.php?page=home');
            exit;
        }

        $result = $this->validateJeuPost();

        if ($result['error'] !== null) {
            $result['data']['id_jeu'] = $id;
            return $this->renderer->render('jeu_form', [
                'mode'  => 'edit',
                'jeu'   => $result['data'],
                'error' => $result['error'],
            ]);
        }

        $this->jeuModel->update($id, $result['data']);
        header('Location: index.php?page=jeu_detail&id=' . $id);
        exit;
    }

    public function delete(): void
    {
        AuthController::requireAdmin();
        $id = isset($_POST['id_jeu']) && ctype_digit((string) $_POST['id_jeu']) ? (int) $_POST['id_jeu'] : 0;

        if ($id > 0) {
            $this->jeuModel->delete($id);
        }

        header('Location: index.php?page=home');
        exit;
    }
}
