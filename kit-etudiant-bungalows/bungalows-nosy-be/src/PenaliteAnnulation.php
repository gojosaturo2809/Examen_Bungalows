<?php

namespace Bungalows;

use PDO;

class PenaliteAnnulation
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Récupère le pourcentage de pénalité applicable.
     *
     * @param string $type Code du type de pénalité
     * @param int $joursAvant Nombre de jours avant l'arrivée
     */
    public function obtenirPourcentage(
        string $type,
        int $joursAvant
    ): ?float {

        $sql = "
            SELECT pa.pourcentage
            FROM penalite_annulation pa
            INNER JOIN type_penalite tp
                ON tp.id = pa.id_type_penalite
            WHERE tp.code = :code
              AND (
                  pa.jours_min IS NULL
                  OR pa.jours_min <= :jours_min
              )
              AND (
                  pa.jours_max IS NULL
                  OR pa.jours_max >= :jours_max
              )
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'code' => $type,
            'jours_min' => $joursAvant,
            'jours_max' => $joursAvant
        ]);

        $resultat = $stmt->fetchColumn();

        return $resultat !== false
            ? (float) $resultat
            : null;
    }
}



