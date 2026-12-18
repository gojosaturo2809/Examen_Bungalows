<?php
namespace Bungalows;

class Devis
{
    /**
     * Vérifie les dates d'une demande de devis.
     *
     * @param array $demande Informations du séjour
     * @param string $jour Date du jour simulée
     * @return array Résultat de la validation
     */
    public function calculer(array $demande, string $jour): array
    {
        $erreurs = [];

        $arrivee = $demande['arrivee'] ?? '';
        $depart = $demande['depart'] ?? '';

        // Vérification de la date d'arrivée
        if (!ValidationDate::estDateReelle($arrivee)) {
            $erreurs[] = "La date d'arrivée n'est pas valide.";
        } elseif (!ValidationDate::arriveeValide($arrivee, $jour)) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // Vérification de la date de départ
        if (!ValidationDate::estDateReelle($depart)) {
            $erreurs[] = "La date de départ n'est pas valide.";
        } elseif (
            ValidationDate::estDateReelle($arrivee)
            && $depart <= $arrivee
        ) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => empty($erreurs)
        ];
    }
}
