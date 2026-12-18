<?php

namespace Bungalows;

use PDO;
use Bungalows\Disponibilite;
class Devis
{
    private PDO $db;
  
    private SejourMinimal $sejourMinimal;
    public function __construct(PDO $db)
    {
        $this->db = $db;
       
        $this->sejourMinimal = new SejourMinimal($db);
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
        $remiseFidelitePourcentage = 0;
        $remiseFidelite = 0;
        $choixRemise = [
            'type' => 'aucune',
            'pourcentage' => 0,
            'montant' => 0,
        ];

    // Calcul des prix selon les saisons
    if (empty($erreurs)) {

        $modeleSaison = new Saison($this->db);

        $prixBase = (int) $bungalow['prix_base'];
        $total = 0;
        $modeleParametre = new Parametre($this->db);
        $majorationWeekend =0;
$majorationWeekend = $modeleParametre->obtenir(
    'MAJORATION_WEEKEND'
);

// Vérification de la durée minimale du séjour
// Vérification de la durée minimale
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

        $coefficientsParNuit = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {

            $pourcentage = $modeleSaison->pourcentagePourNuit($nuit);
            $coefficientsParNuit[] = $pourcentage;

            $prix = $this->calculerPrixNuit(
                (int) $bungalow['prix_base'],
                $pourcentageSaison,
                $nuit,
                $majorationWeekend
            );

            $detail[] = [$nuit, $prix];

            $total += $prix;
        }

        $remiseLongueDuree = $this->calculerRemiseLongueDuree($nombreNuits, $total);
        $net = $total - $remiseLongueDuree['montant'];

        $nb = Fidelite::compterSejoursTermines(
            $this->db,
            (string) ($demande['email'] ?? ''),
            $jour
        );
        $remiseFidelitePourcentage = Fidelite::pourcentage(
            $nb,
            Fidelite::contientHauteSaison($coefficientsParNuit)
        );
        $remiseFidelite = Fidelite::montant($total, $remiseFidelitePourcentage);
        $choixRemise = Remise::choisir(
            $total,
            $remiseLongueDuree['pourcentage'],
            $remiseFidelitePourcentage
        );
        $net = $total - $choixRemise['montant'];
        $taxe = Taxe::calculer($adultes, $nombreNuits);
        $totalAPayer = $net + $taxe;
        $acompte = Acompte::calculer($net, $jour, $arrivee);

        $lignes[] = ['Sous-total du séjour', $total];
        if ($choixRemise['pourcentage'] > 0) {
            $lignes[] = [
                'Remise ' . $choixRemise['type'] . ' (' . $choixRemise['pourcentage'] . ' %)',
                $choixRemise['montant'],
            ];
        }
        $lignes[] = ['Net après remise', $net];
        $lignes[] = ['Taxe de séjour (payée sur place)', $taxe];
        $lignes[] = ['Total', $totalAPayer];
        $lignes[] = ['Acompte à payer en ligne', $acompte];
    }

    return [
        'erreurs' => $erreurs,
        'lignes' => $lignes,
        'detail' => $detail,
        'reservable' => empty($erreurs),
        'nombre_nuits' => isset($nombreNuits) ? $nombreNuits : null,
        'sous_total' => isset($total) ? $total : null,
        'remise_type' => $choixRemise['type'],
        'remise_pourcentage' => $choixRemise['pourcentage'],
        'remise' => $choixRemise['montant'],
        'net' => $net ?? null,
        'taxe' => empty($erreurs) ? ($taxe ?? null) : null,
        'total' => empty($erreurs) ? ($totalAPayer ?? null) : null,
        'acompte' => empty($erreurs) ? ($acompte ?? null) : null,
        'remise_fidelite_pourcentage' => $remiseFidelitePourcentage,
        'remise_fidelite' => $remiseFidelite,
    ];
}

/** Calcule la remise R8 et son montant arrondi à l'ariary le plus proche. */
public function calculerRemiseLongueDuree(int $nombreNuits, int $sousTotal): array
{
    if ($nombreNuits >= 14) {
        $pourcentage = 15;
    } elseif ($nombreNuits >= 7) {
        $pourcentage = 10;
    } else {
        $pourcentage = 0;
    }

    // L'arrondi entier applique la règle 0,5 vers le haut sans flottants.
    $montant = intdiv($sousTotal * $pourcentage + 50, 100);

    return [
        'pourcentage' => $pourcentage,
        'montant' => $montant,
    ];
}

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
    private function dureeValide(string $arrivee, string $depart): bool
{
    $nombreNuits = Dates::ecartJours($arrivee, $depart);

    return $nombreNuits <= 30;
}
private function adultesValides(int $adultes): bool
{
    return $adultes >= 1;
}
private function obtenirSejourMinimal(string $arrivee, string $depart): int
{
    $nuits = Dates::nuits($arrivee, $depart);

    $minimumNoel = $this->parametre->obtenir('SEJOUR_MIN_NOEL');
    $minimumHauteSaison = $this->parametre->obtenir('SEJOUR_MIN_HAUTE_SAISON');
    $minimumNormal = $this->parametre->obtenir('SEJOUR_MIN_NORMAL');

    $hauteSaison = false;

    foreach ($nuits as $nuit) {
        $moisJour = Dates::lire($nuit)->format('m-d');

        // Période du 24 décembre au 1er janvier
        if ($moisJour >= '12-24' || $moisJour <= '01-01') {
            return (int) $minimumNoel;
        }

        if ($this->saison->pourcentagePourNuit($nuit) === 150) {
            $hauteSaison = true;
        }
    }

    return (int) ($hauteSaison ? $minimumHauteSaison : $minimumNormal);
}

}
