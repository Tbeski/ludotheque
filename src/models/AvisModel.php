<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class AvisModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    function getByUserAndGame(int $userId, int $jeuId): ?array
    {
        try{
            $sql = "SELECT id_utilisateur, id_jeu, note, commentaire, date_modification
                    FROM avis_jeu
                    WHERE id_utilisateur = :user_id
                    AND id_jeu = :jeu_id
                    LIMIT 1";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":jeu_id", $jeuId, PDO::PARAM_INT);
            $stmt->execute();

            $avis = $stmt->fetch();

            return $avis !== false ? $avis : null;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans AvisModel : ' . $e->getMessage(), 0, $e); 
        }
    }

    public function save(int $userId, int $jeuId, int $note, ?string $commentaire): void
    {
        try{
            $sql = "INSERT INTO avis_jeu (id_utilisateur, id_jeu, note, commentaire)
                    VALUES (:user_id, :jeu_id, :note, :commentaire)
                    ON DUPLICATE KEY UPDATE
                        note = VALUES(note),
                        commentaire = VALUES(commentaire),
                        date_modification = CURRENT_TIMESTAMP";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":jeu_id", $jeuId, PDO::PARAM_INT);
            $stmt->bindValue(":note", $note, PDO::PARAM_INT);

            if($commentaire === null || $commentaire === ""){
                $stmt->bindValue(":commentaire", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindvalue(":commentaire", $commentaire, PDO::PARAM_STR);
            }

            $stmt->execute();
        } catch (PDOException $e){
            throw new Exception('Erreur dans AvisModel : '. $e->getMessage(), 0, $e);
        }
    }
}