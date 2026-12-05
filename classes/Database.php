<?php

/**
 * Klassen Database hanterar anslutningen till MySQL-databasen.
 * Databasinställningarna hämtas från config.php.
 */
class Database
{
    // Privata egenskaper för databasens anslutningsuppgifter
    private string $host;
    private string $dbname;
    private string $username;
    private string $password;

    /**
     * Konstruktor som läser in databasinställningarna
     * och sparar dem i klassens egenskaper.
     */
    public function __construct()
    {
        // Läs in inställningarna från konfigurationsfilen
        $config = require __DIR__ . '/../config/config.php';

        $this->host = $config['host'];
        $this->dbname = $config['dbname'];
        $this->username = $config['username'];
        $this->password = $config['password'];
    }

    /**
     * Skapar en anslutning till MySQL med hjälp av PDO.
     *
     * @return PDO Databasanslutningen.
     */
    public function connect(): PDO
    {
        // DSN anger databastyp, server, databasnamn och teckenkodning
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

        // Skapa PDO-anslutningen med felhantering och associerade arrayer
        $pdo = new PDO(
            $dsn,
            $this->username,
            $this->password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        // Returnera anslutningen för användning i andra klasser
        return $pdo;
    }
}
