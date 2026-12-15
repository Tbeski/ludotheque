<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class JeuModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // CRUD
    public function create(array $data): int
    {
        try {
            $sql = "INSERT INTO jeu (titre, annee_sortie, duree_minutes, joueurs_min, joueurs_max, age_min, description, image_url, regles_url)
                    VALUES (:titre, :annee_sortie, :duree_minutes, :joueurs_min, :joueurs_max, :age_min, :description, :image_url, :regles_url)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ":titre" => $data["titre"],
                ":annee_sortie" => $data["annee_sortie"] ?? null,
                ":duree_minutes" => $data["duree_minutes"] ?? null,
                ":joueurs_min" => $data["joueurs_min"] ?? 1,
                ":joueurs_max" => $data["joueurs_max"],
                ":age_min" => $data["age_min"] ?? null,
                ":description" => $data["description"] ?? null,
                ":image_url" => $data["image_url"] ?? null,
                ":regles_url" => $data["regles_url"] ?? null,
            ]);

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage(), 0, $e);
        }
    }

    public function readAll(): array
    {
        try {
            // TODO
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function readById(int $id): ?array
    {
        try {
            // TODO
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function update(array $data): int
    {
        try {
            // TODO
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function delete(int $id): int
    {
        try {
            // TODO
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
}
