<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Bungalow
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function trouverParId(int $id): ?array
    {
        $sql = 'SELECT * FROM bungalow WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $bungalow = $stmt->fetch(PDO::FETCH_ASSOC);

        return $bungalow ?: null;
    }
}