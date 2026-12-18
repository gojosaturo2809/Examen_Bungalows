<?php

namespace Bungalows;

use PDO;
use RuntimeException;
use InvalidArgumentException;

class Reservation
{
    private PDO $db;
    private Annulation $annulation;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->annulation = new Annulation($db);
    }

    /**
     * Recherche une réservation par son identifiant.
     */
    public function trouverParId(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM reservation
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reservation ?: null;
    }

    /**
     * Annule une réservation et calcule les montants associés.
     */
    public function annuler(int $id, string $dateAnnulation): array
    {
        // 1. Vérifier la date d'annulation
        if (Dates::lire($dateAnnulation) === null) {
            throw new InvalidArgumentException(
                "Date d'annulation invalide."
            );
        }

        // 2. Rechercher la réservation
        $reservation = $this->trouverParId($id);

        if ($reservation === null) {
            throw new RuntimeException(
                "Réservation introuvable."
            );
        }

        // 3. Vérifier le statut
        if ($reservation['statut'] !== 'CONFIRMEE') {
            throw new RuntimeException(
                "Cette réservation ne peut pas être annulée."
            );
        }

        // 4. Calculer la pénalité et le remboursement
        $resultat = $this->annulation->calculer(
            $dateAnnulation,
            $reservation['arrivee'],
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        // 5. Enregistrer l'annulation
        $sql = "
            UPDATE reservation
            SET statut = 'ANNULEE',
                penalite = :penalite,
                remboursement = :remboursement,
                reste_du = :reste_du
            WHERE id = :id
              AND statut = 'CONFIRMEE'
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'penalite' => $resultat['penalite'],
            'remboursement' => $resultat['remboursement'],
            'reste_du' => $resultat['reste_du'],
            'id' => $id
        ]);

        // Éviter une double annulation
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                "L'annulation n'a pas pu être effectuée."
            );
        }

        return $resultat;
    }
}
