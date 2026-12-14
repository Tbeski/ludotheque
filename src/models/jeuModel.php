<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class jeuModel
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
            // TODO
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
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
