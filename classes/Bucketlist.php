<?php

/**
 * Klassen Bucketlist hanterar mål som lagras i MySQL-databasen.
 * Den innehåller metoder för att hämta, lägga till och radera mål.
 */
class Bucketlist
{
    // Privat egenskap som lagrar databasanslutningen
    private PDO $db;

    /**
     * Konstruktor som tar emot en befintlig PDO-anslutning.
     *
     * @param PDO $db Databasanslutningen.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Hämtar alla mål från databasen.
     * Målen sorteras efter prioritet och skapelsedatum.
     *
     * @return array Lista med sparade mål.
     */
    public function getAll(): array
    {
        $sql = "SELECT * FROM bucketlist
                ORDER BY priority ASC, created_at DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Lägger till ett nytt mål i databasen.
     * Prepared statements används för säker SQL-hantering.
     *
     * @param string $name Målets namn.
     * @param string $description Målets beskrivning.
     * @param int $priority Målets prioritet (1–3).
     * @return bool Om SQL-kommandot lyckades.
     */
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

    /**
     * Raderar ett mål från databasen baserat på dess ID.
     *
     * @param int $id Målets unika ID.
     * @return bool Om SQL-kommandot lyckades.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM bucketlist WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
