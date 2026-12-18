<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class TypeSejourMinimal
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function trouverParCode(string $code): ?array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM type_sejour_minimal WHERE code = :code'
        );

        $requete->execute(['code' => $code]);

        $type = $requete->fetch(PDO::FETCH_ASSOC);

        return $type ?: null;
    }

    public function lister(): array
    {
        $requete = $this->db->query(
            'SELECT * FROM type_sejour_minimal ORDER BY id'
        );

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}