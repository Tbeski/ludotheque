<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class UtilisateurModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CRUD
    public function create(string $pseudo, string $email, string $password): int
    {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if (!$hash){
                throw new Exception("Impossible de hacher le mot de passe");
            }

            $sql = "INSERT INTO utilisateur (pseudo, email, mdp_hash, role)
                    VALUES (:pseudo, :email, :mdp_hash, :role)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":pseudo", $pseudo, PDO::PARAM_STR);
            $stmt->bindValue(":email", $email, PDO::PARAM_STR);
            $stmt->bindValue(":mdp_hash", $hash, PDO::PARAM_STR);
            $stmt->bindValue(":role", "user", PDO::PARAM_STR);
            $stmt->execute();

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception('Erreur lors de la création de l\'utilisateur : ' . $e->getMessage(), 0, $e);
        }
    }

    public function readByEmail(string $email): ?array
    {
        try {
            $sql = "SELECT id_utilisateur, pseudo, email, mdp_hash, role, date_creation
                    FROM utilisateur
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue("email", $email, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch();
            return $user !== false ? $user : null;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage(), 0, $e);
        }
    }

    public function readByPseudo(string $pseudo): ?array
    {
        try {
            $sql = "SELECT id_utilisateur, pseudo, email, mdp_hash, role, date_creation
                    FROM utilisateur
                    WHERE pseudo = :pseudo
                    LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue("pseudo", $pseudo, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch();
            return $user !== false ? $user : null;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage(), 0, $e);
        }
    }
}
