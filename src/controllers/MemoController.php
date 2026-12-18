<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\CollectionModel;
use App\models\JeuModel;
use App\models\MemoModel;
use App\utils\ViewRenderer;

class MemoController
{
    private MemoModel $memoModel;
    private JeuModel $jeuModel;
    private CollectionModel $collectionModel;
    private ViewRenderer $renderer;

    public function __construct(
        MemoModel $memoModel,
        JeuModel $jeuModel,
        CollectionModel $collectionModel,
        ViewRenderer $renderer
    ) {
        $this->memoModel = $memoModel;
        $this->jeuModel = $jeuModel;
        $this->collectionModel = $collectionModel;
        $this->renderer = $renderer;
    }

    public function form(): string
    {
        AuthController::requireAuth();

        $rawId = $_GET['jeu_id'] ?? $_GET['id'] ?? '';
        $jeuId = ctype_digit((string) $rawId) ? (int) $rawId : 0;

        $jeu = $jeuId > 0 ? $this->jeuModel->readById($jeuId) : null;
        if ($jeu === null) {
            header('Location: index.php?page=home');
            exit;
        }

        return $this->renderer->render('memo_form', [
            'jeu'     => $jeu,
            'titre'   => '',
            'contenu' => '',
            'error'   => null,
        ]);
    }

    public function create(): ?string
    {
        AuthController::requireAuth();

        $rawId = $_POST['jeu_id'] ?? $_GET['jeu_id'] ?? '';
        $jeuId = ctype_digit((string) $rawId) ? (int) $rawId : 0;

        $jeu = $jeuId > 0 ? $this->jeuModel->readById($jeuId) : null;
        if ($jeu === null) {
            header('Location: index.php?page=home');
            exit;
        }

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $titre = trim((string) ($_POST['titre'] ?? ''));
        $contenu = trim((string) ($_POST['contenu'] ?? ''));

        if ($titre === '' || $contenu === '') {
            return $this->renderer->render('memo_form', [
                'jeu'     => $jeu,
                'titre'   => $titre,
                'contenu' => $contenu,
                'error'   => 'Le titre et le contenu du mémo sont obligatoires.',
            ]);
        }

        if (mb_strlen($titre) > 150) {
            return $this->renderer->render('memo_form', [
                'jeu'     => $jeu,
                'titre'   => $titre,
                'contenu' => $contenu,
                'error'   => 'Le titre ne peut pas dépasser 150 caractères.',
            ]);
        }

        if ($userId > 0) {
            if (!$this->collectionModel->hasGame($userId, $jeuId)) {
                $this->collectionModel->addGame($userId, $jeuId);
            }

            $this->memoModel->create($userId, $jeuId, $titre, $contenu);
        }

        header('Location: index.php?page=jeu_detail&id=' . $jeuId);
        exit;
    }

    public function detail(): string
    {
        AuthController::requireAuth();

        $rawId = $_GET['id'] ?? '';
        $memoId = ctype_digit((string) $rawId) ? (int) $rawId : 0;
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $memo = ($memoId > 0 && $userId > 0)
            ? $this->memoModel->getByIdAndUser($memoId, $userId)
            : null;

        if ($memo === null) {
            header('Location: index.php?page=home');
            exit;
        }

        $jeu = $this->jeuModel->readById((int) $memo['id_jeu']);

        return $this->renderer->render('memo_detail', [
            'memo' => $memo,
            'jeu'  => $jeu ?? [],
        ]);
    }
}