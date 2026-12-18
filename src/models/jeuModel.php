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

    public function search(string $q = ""): array
    {
        try {
            $q = trim($q);

            if ($q === "") {
                return $this->readAll();
            }

            $terms = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            $conditions = [];
            $params = [];

            foreach ($terms as $index => $term) {
                $paramName = ':term_' . $index;
                $conditions[] = "titre LIKE {$paramName}";
                $params[$paramName] = '%' . $term . '%';
            }

            $sql = "SELECT id_jeu, titre, duree_minutes, joueurs_min, joueurs_max, age_min, image_url
                    FROM jeu
                    WHERE " . implode(' AND ', $conditions) . "
                    ORDER BY titre ASC";

            $stmt = $this->pdo->prepare($sql);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, '%' . $value . '%', PDO::PARAM_STR);
            }

            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erreur lors de la recherche: " . $e->getMessage(), 0, $e);
        }
    }

    public function readAll(): array
    {
        try {
            $sql = "SELECT id_jeu, titre, duree_minutes, joueurs_min, joueurs_max, age_min, image_url FROM jeu ORDER BY titre ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function readById(int $id): ?array
    {
        try {
            $sql = "SELECT * FROM jeu WHERE id_jeu = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $jeu = $stmt->fetch();
            return $jeu !== false ? $jeu : null;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage(), 0, $e);
        }
    }

    public function update(int $id, array $data): int
    {
        try {
            $sql = "UPDATE jeu SET
                        titre = :titre,
                        annee_sortie = :annee_sortie,
                        duree_minutes = :duree_minutes,
                        joueurs_min = :joueurs_min,
                        joueurs_max = :joueurs_max,
                        age_min = :age_min,
                        description = :description,
                        image_url = :image_url,
                        regles_url = :regles_url
                    WHERE id_jeu = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ":id" => $id,
                ":titre" => $data["titre"],
                ":annee_sortie" => $data["annee_sortie"] ?? null,
                ":duree_minutes" => $data["duree_minutes"] ?? null,
                ":joueurs_min" => $data["joueurs_min"] ?? null,
                ":joueurs_max" => $data["joueurs_max"],
                ":age_min" => $data["age_min"] ?? null,
                ":description" => $data["description"] ?? null,
                ":image_url" => $data["image_url"] ?? null,
                ":regles_url" => $data["regles_url"] ?? null,
            ]);

            return $stmt->rowCount();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function delete(int $id): void
    {
        try {
            $sql = "DELETE FROM jeu WHERE id_jeu = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
}
