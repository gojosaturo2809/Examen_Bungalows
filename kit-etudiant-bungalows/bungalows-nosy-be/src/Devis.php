<?php

namespace Bungalows;

use PDO;
use Bungalows\Bungalow;
class Devis
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Vérifie les dates et la capacité du bungalow.
     *
     * @param array $demande Informations du séjour
     * @param string $jour Date du jour simulée
     * @return array Résultat du devis
     */
    public function calculer(array $demande, string $jour): array
{
    $erreurs = [];

    $arrivee = $demande['arrivee'] ?? '';
    $depart = $demande['depart'] ?? '';

    // R1 : Vérification des dates
    if (Dates::lire($jour) === null) {
        $erreurs[] = "La date du jour est invalide.";
    }

    if (Dates::lire($arrivee) === null) {
        $erreurs[] = "La date d'arrivée n'est pas valide.";
    } elseif (Dates::lire($jour) !== null && $arrivee < $jour) {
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
    $adultes = (int) ($demande['adultes'] ?? 0);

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

    $bungalow = null;

    // R3 : Vérification de la capacité du bungalow
    if (empty($erreurs)) {
        $modeleBungalow = new Bungalow($this->db);

        $bungalow = $modeleBungalow->trouverParId(
            (int) $demande['id_bungalow']
        );

        if ($bungalow === null) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";
        } else {
            $enfants = (int) ($demande['enfants'] ?? 0);
            $capacite = (int) $bungalow['capacite'];

            if (!$this->capaciteValide($adultes, $enfants, $capacite)) {
                $erreurs[] = "La capacité du bungalow est insuffisante.";
            }
        }
    }

    $detail = [];
    $lignes = [];

    // Calcul des prix selon les saisons
    if (empty($erreurs)) {

        $modeleSaison = new Saison($this->db);

        $prixBase = (int) $bungalow['prix_base'];
        $total = 0;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {

            $pourcentage = $modeleSaison->pourcentagePourNuit($nuit);

            $prix = $this->calculerPrixNuit(
                $prixBase,
                $pourcentage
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

private function calculerPrixNuit(int $prixBase, int $pourcentage): int
{
    return intdiv(
        $prixBase * $pourcentage + 50,
        100
    );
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
    private function dureeValide(string $arrivee, string $depart): bool
{
    $nombreNuits = Dates::ecartJours($arrivee, $depart);

    return $nombreNuits <= 30;
}
private function adultesValides(int $adultes): bool
{
    return $adultes >= 1;
}


}
