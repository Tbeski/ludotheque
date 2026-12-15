<?php

declare(strict_types=1);

namespace App\utils;

use PDO;
use PDOException;
use Exception;

/**
 * Manages a single shared PDO database connection using the Singleton pattern.
 */
final class Database
{
    private const HOST = 'localhost';
    private const DBNAME = 'ludotheque';
    private const USER = 'root';
    private const PASS = '';
    private const CHARSET = 'utf8mb4';

    private static ?self $instance = null;
    private PDO $connection;

    /**
     * Private constructor to prevent direct instantiation.
     *
     * @throws Exception If the database connection fails.
     */
    private function __construct()
    {
        try {
            $dsn = 'mysql:host='.self::HOST.';dbname='.self::DBNAME.';charset='.self::CHARSET;
            $this->connection = new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            throw new Exception('Database connection error: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Returns the unique instance of Database.
     *
     * @return self
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Returns the active PDO connection.
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
