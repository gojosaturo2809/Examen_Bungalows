<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Parametre
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function obtenir(string $code): ?float
    {
        $requete = $this->db->prepare(
            'SELECT valeur FROM parametre WHERE code = :code'
        );

        $requete->execute(['code' => $code]);

        $valeur = $requete->fetchColumn();

        return $valeur !== false ? (float) $valeur : null;
    }
}
