<?php

declare(strict_types=1);

namespace App\models;

use Exception;
use PDO;
use PDOException;

class MemoModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByUserAndGame(int $userId, int $jeuId): array
    {
        try {
            $sql = "SELECT id_memo, id_utilisateur, id_jeu, titre, contenu, date_creation, date_modification
                    FROM memo
                    WHERE id_utilisateur = :user_id
                      AND id_jeu = :jeu_id
                    ORDER BY date_modification DESC, id_memo DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':jeu_id', $jeuId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans MemoModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function create(int $userId, int $jeuId, string $titre, string $contenu): int
    {
        try {
            $sql = "INSERT INTO memo (id_utilisateur, id_jeu, titre, contenu)
                    VALUES (:user_id, :jeu_id, :titre, :contenu)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':jeu_id', $jeuId, PDO::PARAM_INT);
            $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
            $stmt->bindValue(':contenu', $contenu, PDO::PARAM_STR);
            $stmt->execute();

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans MemoModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function getByIdAndUser(int $memoId, int $userId): ?array
    {
        try {
            $sql = "SELECT id_memo, id_utilisateur, id_jeu, titre, contenu, date_creation, date_modification
                    FROM memo
                    WHERE id_memo = :id_memo
                      AND id_utilisateur = :user_id
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id_memo', $memoId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            $memo = $stmt->fetch(PDO::FETCH_ASSOC);

            return $memo !== false ? $memo : null;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans MemoModel : ' . $e->getMessage(), 0, $e);
        }
    }
}