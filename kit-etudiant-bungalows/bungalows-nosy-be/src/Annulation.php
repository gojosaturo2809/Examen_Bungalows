<?php

namespace Bungalows;

use PDO;
use RuntimeException;
use InvalidArgumentException;

class Annulation
{
    private Saison $saison;
    private PenaliteAnnulation $penaliteAnnulation;

    public function __construct(PDO $db)
    {
        $this->saison = new Saison($db);
        $this->penaliteAnnulation = new PenaliteAnnulation($db);
    }

    /**
     * Calcule la pénalité et les montants liés à l'annulation.
     */
    public function calculer(
        string $dateAnnulation,
        string $arrivee,
        int $net,
        int $verse
    ): array {

        // Vérification des dates
        if (
            Dates::lire($dateAnnulation) === null
            || Dates::lire($arrivee) === null
        ) {
            throw new InvalidArgumentException("Date invalide.");
        }

        // Vérification des montants
        if ($net < 0 || $verse < 0) {
            throw new InvalidArgumentException(
                "Les montants ne peuvent pas être négatifs."
            );
        }

        // Calcul du nombre de jours avant l'arrivée
        // Une valeur négative signifie que l'arrivée est dépassée.
        $joursAvant = Dates::ecartJours(
            $dateAnnulation,
            $arrivee
        );

        // Détermination du type de saison à l'arrivée
        $pourcentageSaison = $this->saison->pourcentagePourNuit($arrivee);

        $typePenalite = $pourcentageSaison === 150
            ? 'HAUTE_SAISON'
            : 'HORS_HAUTE_SAISON';

        // Récupération du pourcentage depuis la base de données
        $pourcentage = $this->penaliteAnnulation->obtenirPourcentage(
            $typePenalite,
            $joursAvant
        );

        if ($pourcentage === null) {
            throw new RuntimeException(
                "Aucun barème de pénalité ne correspond à cette annulation."
            );
        }

        // Calcul de la pénalité avec arrondi à l'Ariary
        $penalite = (int) floor(
            ($net * $pourcentage / 100) + 0.5
        );

        // Calcul du remboursement
        $remboursement = max(0, $verse - $penalite);

        // Calcul du reste dû
        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant' => $joursAvant,
            'type_saison' => $typePenalite,
            'pourcentage' => $pourcentage,
            'net' => $net,
            'verse' => $verse,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
}
