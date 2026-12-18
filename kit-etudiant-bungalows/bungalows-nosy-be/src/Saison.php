<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class Saison
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retourne le pourcentage applicable à une nuit.
     */
    public function pourcentagePourNuit(string $nuit): int
    {
        $moisJour = substr($nuit, 5, 5);

        $requete = $this->db->query('SELECT * FROM saison');

        $saisons = $requete->fetchAll(PDO::FETCH_ASSOC);

        foreach ($saisons as $saison) {
            $debut = $saison['jour_debut'];
            $fin = $saison['jour_fin'];

            if ($debut <= $fin) {
                $correspond = $moisJour >= $debut
                    && $moisJour <= $fin;
            } else {
                // Saison qui traverse le changement d'année.
                $correspond = $moisJour >= $debut
                    || $moisJour <= $fin;
            }

            if ($correspond) {
                return (int) $saison['pourcentage'];
            }
        }

        // Par défaut : basse saison.
        return 100;
    }
}