<?php

namespace Bungalows;

use PDO;
use RuntimeException;

class Devis
{
    private PDO $db;
    private SejourMinimal $sejourMinimal;
    private Disponibilite $disponibilite;
    private Saison $saison;
    private Parametre $parametre;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->sejourMinimal = new SejourMinimal($db);
        $this->disponibilite = new Disponibilite($db);
        $this->saison = new Saison($db);
        $this->parametre = new Parametre($db);
    }

    /**
     * Vérifie la demande et calcule le devis.
     *
     * @param array $demande Informations du séjour
     * @param string $jour Date du jour simulée
     * @return array Résultat du devis
     */
    public function calculer(array $demande, string $jour): array
    {
        $erreurs = [];
        $detail = [];
        $lignes = [];

        $arrivee = $demande['arrivee'] ?? '';
        $depart = $demande['depart'] ?? '';
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        $idBungalow = (int) ($demande['id_bungalow'] ?? 0);

        // R1 : Vérification des dates

        if (Dates::lire($jour) === null) {
            $erreurs[] = "La date du jour est invalide.";
        }

        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivée n'est pas valide.";
        } elseif (
            Dates::lire($jour) !== null
            && $arrivee < $jour
        ) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        if (Dates::lire($depart) === null) {
            $erreurs[] = "La date de départ n'est pas valide.";
        } elseif (
            Dates::lire($arrivee) !== null
            && $depart <= $arrivee
        ) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        // Règle : au moins un adulte

        if (!$this->adultesValides($adultes)) {
            $erreurs[] = "Le séjour doit comprendre au moins un adulte.";
        }

        // Règle : 30 nuits maximum

        if (
            Dates::lire($arrivee) !== null
            && Dates::lire($depart) !== null
            && $depart > $arrivee
            && !$this->dureeValide($arrivee, $depart)
        ) {
            $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits.";
        }

        // Récupération du bungalow

        $bungalow = null;

        if (empty($erreurs)) {
            $modeleBungalow = new Bungalow($this->db);

            $bungalow = $modeleBungalow->trouverParId($idBungalow);

            if ($bungalow === null) {
                $erreurs[] = "Le bungalow sélectionné n'existe pas.";
            }
        }

        // R2 : Vérification de la disponibilité

        if (empty($erreurs)) {
            $idReservationAIgnorer = isset($demande['id_reservation_a_ignorer'])
                ? (int) $demande['id_reservation_a_ignorer']
                : null;

            if (!$this->disponibilite->estDisponible(
                $idBungalow,
                $arrivee,
                $depart,
                $idReservationAIgnorer
            )) {
                $erreurs[] = "Le bungalow n'est pas disponible pour cette période.";
            }
        }

        // R3 : Vérification de la capacité

        if (empty($erreurs)) {
            $capacite = (int) $bungalow['capacite'];

            if (!$this->capaciteValide($adultes, $enfants, $capacite)) {
                $erreurs[] = "La capacité du bungalow est insuffisante.";
            }
        }

        // Vérification de la durée minimale du séjour

        if (empty($erreurs)) {
            $nombreNuits = Dates::ecartJours($arrivee, $depart);

            $minimum = $this->sejourMinimal->obtenirMinimum(
                $arrivee,
                $depart
            );

            if ($nombreNuits < $minimum) {
                $erreurs[] = "La durée minimale pour cette période est de "
                    . $minimum . " nuits. Votre séjour comporte "
                    . $nombreNuits . " nuit(s).";
            }
        }

        // Calcul des prix selon les saisons

        if (empty($erreurs)) {
            $prixBase = (int) $bungalow['prix_base'];
            $total = 0;

            $majorationWeekend = $this->parametre->obtenir(
                'MAJORATION_WEEKEND'
            );

            if ($majorationWeekend === null) {
                throw new RuntimeException(
                    "Le paramètre MAJORATION_WEEKEND est introuvable."
                );
            }

            foreach (Dates::nuits($arrivee, $depart) as $nuit) {
                $pourcentageSaison = $this->saison->pourcentagePourNuit($nuit);

                $prix = $this->calculerPrixNuit(
                    $prixBase,
                    $pourcentageSaison,
                    $nuit,
                    (float) $majorationWeekend
                );

                $detail[] = [$nuit, $prix];

                $total += $prix;
            }

            $lignes[] = ['Prix total du séjour', $total];
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => empty($erreurs)
        ];
    }

    /**
     * Calcule le prix d'une nuit selon la saison et le week-end.
     */
    private function calculerPrixNuit(
        int $prixBase,
        int $pourcentageSaison,
        string $nuit,
        float $majorationWeekend
    ): int {
        $date = Dates::lire($nuit);
        $jourSemaine = (int) $date->format('N');

        $pourcentageWeekend = in_array($jourSemaine, [5, 6])
            ? 100 + $majorationWeekend
            : 100;

        $prix = $prixBase
            * $pourcentageSaison
            * $pourcentageWeekend
            / 10000;

        return (int) floor($prix + 0.5);
    }

    /**
     * Vérifie si le nombre de personnes respecte la capacité.
     * Deux enfants occupent une place.
     */
    private function capaciteValide(
        int $adultes,
        int $enfants,
        int $capacite
    ): bool {
        $placesOccupees = $adultes + intdiv($enfants + 1, 2);

        return $placesOccupees <= $capacite;
    }

    /**
     * Vérifie que le séjour ne dépasse pas 30 nuits.
     */
    private function dureeValide(
        string $arrivee,
        string $depart
    ): bool {
        $nombreNuits = Dates::ecartJours($arrivee, $depart);

        return $nombreNuits <= 30;
    }

    /**
     * Vérifie qu'au moins un adulte est présent.
     */
    private function adultesValides(int $adultes): bool
    {
        return $adultes >= 1;
    }
}
