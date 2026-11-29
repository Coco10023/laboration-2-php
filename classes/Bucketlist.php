<?php

class Bucketlist
{
    private PDO $db;

    // Konstruktor som tar emot databasanslutningen
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Hämtar alla mål från databasen
    public function getAll(): array
    {
        $sql = "SELECT * FROM bucketlist
                ORDER BY priority ASC, created_at DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Lägger till ett nytt mål i databasen
    public function add(
        string $name,
        string $description,
        int $priority
    ): bool {
        $sql = "INSERT INTO bucketlist
                (name, description, priority)
                VALUES (:name, :description, :priority)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':priority' => $priority
        ]);
    }

    // Raderar ett mål från databasen
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM bucketlist WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
