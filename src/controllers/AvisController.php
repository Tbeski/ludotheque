<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\AvisModel;
use App\models\CollectionModel;
use App\models\JeuModel;
use App\utils\ViewRenderer;

class AvisController
{
    private AvisModel $avisModel;
    private JeuModel $jeuModel;
    private CollectionModel $collectionModel;
    private ViewRenderer $renderer;

    public function __construct(
        AvisModel $avisModel,
        JeuModel $jeuModel,
        CollectionModel $collectionModel,
        ViewRenderer $renderer
    ) {
        $this->avisModel = $avisModel;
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

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $avis = $userId > 0 ? $this->avisModel->getByUserAndGame($userId, $jeuId) : null;

        return $this->renderer->render('avis_form', [
            'jeu'   => $jeu,
            'avis'  => $avis,
            'error' => null,
        ]);
    }

    public function save(): ?string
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
        $rawNote = $_POST['note'] ?? '';
        $note = filter_var($rawNote, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 5],
        ]);

        $commentaire = trim((string) ($_POST['commentaire'] ?? ''));

        if ($note === false) {
            $avisActuel = $userId > 0 ? $this->avisModel->getByUserAndGame($userId, $jeuId) : null;
            return $this->renderer->render('avis_form', [
                'jeu'   => $jeu,
                'avis'  => array_merge($avisActuel ?? [], [
                    'note'        => is_numeric($rawNote) ? (int) $rawNote : null,
                    'commentaire' => $commentaire,
                ]),
                'error' => 'Choisis une note valide entre 1 et 5.',
            ]);
        }

        if ($userId > 0) {
            if (!$this->collectionModel->hasGame($userId, $jeuId)) {
                $this->collectionModel->addGame($userId, $jeuId);
            }

            $this->avisModel->save(
                $userId,
                $jeuId,
                $note,
                $commentaire !== '' ? $commentaire : null
            );
        }

        header('Location: index.php?page=jeu_detail&id=' . $jeuId);
        exit;
    }
}