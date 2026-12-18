<?php

namespace Bungalows;

use PDO;
use Bungalows\Disponibilite;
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

        // R1 : Vérification des dates réelles
        if (Dates::lire($jour) === null) {
            $erreurs[] = "La date du jour est invalide.";
        }

        $arriveeDate = Dates::lire($arrivee);
        $departDate = Dates::lire($depart);
        if ($arriveeDate === null || $departDate === null) {
            $erreurs[] = "Une date saisie n'est pas valide.";
        } elseif ($arrivee < $jour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        if ($arriveeDate !== null && $departDate !== null && $depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        // Une date invalide ou un ordre invalide arrête les contrôles dépendants.
        $datesValides = Dates::lire($jour) !== null
            && $arriveeDate !== null
            && $departDate !== null
            && $arrivee >= $jour
            && $depart > $arrivee;
        $ordreDatesValide = $arriveeDate !== null && $departDate !== null && $depart > $arrivee;
        if (!$datesValides && ($arriveeDate === null || $departDate === null || !$ordreDatesValide)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
                'message' => null,
            ];
        }

        // R3 : Vérification de la capacité du bungalow
        $bungalow = null;
        if ($datesValides) {
            $modeleBungalow = new Bungalow($this->db);
            $bungalow = $modeleBungalow->trouverParId((int) ($demande['id_bungalow'] ?? 0));

            if ($bungalow === null) {
                $erreurs[] = "Le bungalow sélectionné n'existe pas.";
            } else {
                $adultes = (int) ($demande['adultes'] ?? 0);
                $enfants = (int) ($demande['enfants'] ?? 0);
                $capacite = (int) $bungalow['capacite'];

                if (!$this->capaciteValide($adultes, $enfants, $capacite)) {
                    $erreurs[] = "La capacité du bungalow est insuffisante.";
                }
            }
        }

        // R4 : au moins un adulte et 30 nuits maximum.
        $adultes = (int) ($demande['adultes'] ?? 0);
        if (!$this->adultesValides($adultes)) {
            $erreurs[] = "Le séjour doit comprendre au moins un adulte.";
        }

        if ($datesValides && !$this->dureeValide($arrivee, $depart)) {
            $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits.";
        }

        // R2 : contrôler la disponibilité uniquement quand dates et bungalow sont valides.
        if ($datesValides && $bungalow !== null) {
            $disponibilite = new Disponibilite($this->db);
            if (!$disponibilite->estDisponible((int) $demande['id_bungalow'], $arrivee, $depart)) {
                $erreurs[] = "Le bungalow n'est pas disponible pour ces dates.";
            }
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => empty($erreurs),
            'message' => empty($erreurs) ? 'demande acceptable' : null
        ];
    }

    /**
     * Récupère un bungalow par son identifiant.
     */
    private function trouverBungalow(int $id): ?array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM bungalow WHERE id = ?'
        );

        $requete->execute([$id]);

        $bungalow = $requete->fetch(PDO::FETCH_ASSOC);

        return $bungalow ?: null;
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
