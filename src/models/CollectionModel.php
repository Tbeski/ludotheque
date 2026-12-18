<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class CollectionModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CRUD
    public function hasGame(int $userId, int $jeuId): bool
    {
        try {
            $sql = "SELECT 1 FROM possede_jeu WHERE id_utilisateur = :user_id AND id_jeu = :jeu_id LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":jeu_id", $jeuId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchColumn() !== false;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function getGameIdsByUser(int $userId): array
    {
        try {
            $sql = "SELECT id_jeu FROM possede_jeu WHERE id_utilisateur = :user_id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
            $stmt->execute();

            return array_map("intval", $stmt->fetchAll(PDO::FETCH_COLUMN));
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function addGame(int $userId, int $jeuId): void
    {
        try{
            $sql = "INSERT IGNORE INTO possede_jeu (id_utilisateur, id_jeu) VALUES (:user_id, :jeu_id)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindValue(':jeu_id', $jeuId, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function getOwnedGamesWithStats(int $userId): array
    {
        try {
            $sql = "SELECT
                        j.*,
                        pj.date_ajout,
                        aj.note,
                        COUNT(DISTINCT m.id_memo) AS nb_memos
                    FROM possede_jeu pj
                    INNER JOIN jeu j ON j.id_jeu = pj.id_jeu
                    LEFT JOIN avis_jeu aj
                        ON aj.id_utilisateur = pj.id_utilisateur
                        AND aj.id_jeu = pj.id_jeu
                    LEFT JOIN memo m
                        ON m.id_utilisateur = pj.id_utilisateur
                        AND m.id_jeu = pj.id_jeu
                    WHERE pj.id_utilisateur = :user_id
                    GROUP BY j.id_jeu, pj.date_ajout, aj.note
                    ORDER BY pj.date_ajout DESC, j.titre ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function getUserCollectionStats(int $userId): array
    {
        try {
            $sqlExt = "SELECT COUNT(*) FROM possede_extension WHERE id_utilisateur = :user_id";
            $stmtExt = $this->pdo->prepare($sqlExt);
            $stmtExt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmtExt->execute();
            $nbExtensions = (int) $stmtExt->fetchColumn();

            $sqlParties = "SELECT COUNT(*) FROM partie WHERE id_utilisateur = :user_id";
            $stmtParties = $this->pdo->prepare($sqlParties);
            $stmtParties->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmtParties->execute();
            $nbParties = (int) $stmtParties->fetchColumn();

            $sqlMemos = "SELECT COUNT(*) FROM memo WHERE id_utilisateur = :user_id";
            $stmtMemos = $this->pdo->prepare($sqlMemos);
            $stmtMemos->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmtMemos->execute();
            $nbMemos = (int) $stmtMemos->fetchColumn();

            return [
                'nb_extensions' => $nbExtensions,
                'nb_parties'    => $nbParties,
                'nb_memos'      => $nbMemos,
            ];
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }

    public function removeGame(int $userId, int $jeuId): int
    {
        try{
            $sql = "DELETE FROM possede_jeu
                    WHERE id_utilisateur = :user_id
                        AND id_jeu = :jeu_id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":jeu_id", $jeuId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans CollectionModel : ' . $e->getMessage(), 0, $e);
        }
    }
}
