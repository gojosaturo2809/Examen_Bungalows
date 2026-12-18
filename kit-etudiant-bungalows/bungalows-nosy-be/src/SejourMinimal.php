<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

class SejourMinimal
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Vérifie si une nuit appartient à une période.
     * Les périodes peuvent traverser le changement d'année.
     */
    private function correspondAUnePeriode(
        string $nuit,
        string $debut,
        string $fin
    ): bool {
        $moisJour = substr($nuit, 5, 5);

        if ($debut <= $fin) {
            return $moisJour >= $debut && $moisJour <= $fin;
        }

        return $moisJour >= $debut || $moisJour <= $fin;
    }

    /**
     * Retourne la durée minimale applicable au séjour.
     */
    public function obtenirMinimum(
        string $arrivee,
        string $depart
    ): int {
        $requete = $this->db->query(
            'SELECT
                sm.jour_debut,
                sm.jour_fin,
                sm.nuits_minimales,
                t.code AS type
             FROM sejour_minimal sm
             INNER JOIN type_sejour_minimal t
                ON t.id = sm.id_type'
        );

        $periodes = $requete->fetchAll(PDO::FETCH_ASSOC);

        $nuits = Dates::nuits($arrivee, $depart);

        // Minimum par défaut
        $minimum = 1;

        foreach ($nuits as $nuit) {
            foreach ($periodes as $periode) {
                if ($this->correspondAUnePeriode(
                    $nuit,
                    $periode['jour_debut'],
                    $periode['jour_fin']
                )) {
                    $minimum = max(
                        $minimum,
                        (int) $periode['nuits_minimales']
                    );
                }
            }
        }

        return $minimum;
    }
}