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
     * Enregistre une nouvelle réservation.
     *
     * La vérification de disponibilité et l'insertion
     * sont effectuées dans la même transaction.
     */
    public function reserver(
        array $demande,
        string $jour,
        int $taxe,
        int $verse
    ): int {
        $transactionOuverte = false;

        try {
            // Verrouillage immédiat de la base SQLite.
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            // Vérification des informations du client.
            if (
                empty(trim($demande['nom_client'] ?? ''))
                || empty(trim($demande['email'] ?? ''))
            ) {
                throw new InvalidArgumentException(
                    "Le nom et l'email du client sont obligatoires."
                );
            }

            // Vérification des montants.
            if ($taxe < 0 || $verse < 0) {
                throw new InvalidArgumentException(
                    "Les montants ne peuvent pas être négatifs."
                );
            }

            // Recalcul du devis et vérification des règles.
            $devis = new Devis($this->db);
            $resultat = $devis->calculer($demande, $jour);

            if (!$resultat['reservable']) {
                throw new RuntimeException(
                    implode(' ', $resultat['erreurs'])
                );
            }

            // Récupération du prix net calculé.
            $net = (int) $resultat['lignes'][0][1];

            // Enregistrement de la réservation.
            $sql = "
                INSERT INTO reservation (
                    id_bungalow,
                    nom_client,
                    email,
                    arrivee,
                    depart,
                    adultes,
                    enfants,
                    statut,
                    net,
                    taxe,
                    verse,
                    cree_le
                ) VALUES (
                    :id_bungalow,
                    :nom_client,
                    :email,
                    :arrivee,
                    :depart,
                    :adultes,
                    :enfants,
                    'CONFIRMEE',
                    :net,
                    :taxe,
                    :verse,
                    :cree_le
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_bungalow' => (int) $demande['id_bungalow'],
                'nom_client' => trim($demande['nom_client']),
                'email' => trim($demande['email']),
                'arrivee' => $demande['arrivee'],
                'depart' => $demande['depart'],
                'adultes' => (int) $demande['adultes'],
                'enfants' => (int) ($demande['enfants'] ?? 0),
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $verse,
                'cree_le' => date('Y-m-d H:i:s')
            ]);

            $id = (int) $this->db->lastInsertId();

            $this->db->exec('COMMIT');
            $transactionOuverte = false;

            return $id;

        } catch (\Throwable $e) {

            if ($transactionOuverte) {
                $this->db->exec('ROLLBACK');
            }

            throw $e;
        }
    }

    /**
     * Annule une réservation et calcule les montants associés.
     */
    public function annuler(int $id, string $dateAnnulation): array
    {
        $transactionOuverte = false;

        try {
            // Verrouillage pour éviter les doubles annulations.
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            // Vérification de la date.
            if (Dates::lire($dateAnnulation) === null) {
                throw new InvalidArgumentException(
                    "Date d'annulation invalide."
                );
            }

            // Recherche de la réservation.
            $reservation = $this->trouverParId($id);

            if ($reservation === null) {
                throw new RuntimeException(
                    "Réservation introuvable."
                );
            }

            // Vérification du statut.
            if ($reservation['statut'] !== 'CONFIRMEE') {
                throw new RuntimeException(
                    "Cette réservation ne peut pas être annulée."
                );
            }

            // Calcul de la pénalité et du remboursement.
            $resultat = $this->annulation->calculer(
                $dateAnnulation,
                $reservation['arrivee'],
                (int) $reservation['net'],
                (int) $reservation['verse']
            );

            // Enregistrement de l'annulation.
            $sql = "
                UPDATE reservation
                SET statut = 'ANNULEE',
                    penalite = :penalite,
                    remboursement = :remboursement,
                    annulee_le = :annulee_le
                WHERE id = :id
                  AND statut = 'CONFIRMEE'
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'penalite' => $resultat['penalite'],
                'remboursement' => $resultat['remboursement'],
                'annulee_le' => $dateAnnulation,
                'id' => $id
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    "L'annulation n'a pas pu être effectuée."
                );
            }

            $this->db->exec('COMMIT');
            $transactionOuverte = false;

            return $resultat;

        } catch (\Throwable $e) {

            if ($transactionOuverte) {
                $this->db->exec('ROLLBACK');
            }

            throw $e;
        }
    }
    public function lister(): array
{
    $sql = "
        SELECT r.*, b.nom AS bungalow
        FROM reservation r
        INNER JOIN bungalow b ON b.id = r.id_bungalow
        ORDER BY r.cree_le DESC
    ";

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
}
