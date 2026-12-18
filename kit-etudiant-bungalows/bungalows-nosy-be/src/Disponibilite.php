<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Vérifier si le bungalow existe
    public function bungalowExiste(int $idBungalow): bool
    {
        $sql = "SELECT COUNT(*)
                FROM bungalow
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idBungalow]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Compter les réservations qui se chevauchent
    public function nombreReservationsEnConflit(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationAIgnorer = null
    ): int {

        $sql = "SELECT COUNT(*)
                FROM reservation
                WHERE id_bungalow = :id_bungalow
                AND statut = 'CONFIRMEE'
                AND arrivee < :depart
                AND depart > :arrivee";

        $params = [
            'id_bungalow' => $idBungalow,
            'depart' => $depart,
            'arrivee' => $arrivee
        ];

        // Ignorer une réservation précise si nécessaire
        if ($idReservationAIgnorer !== null) {
            $sql .= " AND id <> :id_ignorer";
            $params['id_ignorer'] = $idReservationAIgnorer;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    // Vérifier la disponibilité complète
    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationAIgnorer = null
    ): bool {

        // Vérifier les réservations
        $conflits = $this->nombreReservationsEnConflit(
            $idBungalow,
            $arrivee,
            $depart,
            $idReservationAIgnorer
        );

        if ($conflits > 0) {
            return false;
        }

        // Vérifier les périodes de fermeture
        $sql = "SELECT COUNT(*)
                FROM fermeture
                WHERE id_bungalow = :id_bungalow
                AND debut < :depart
                AND fin > :arrivee";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_bungalow' => $idBungalow,
            'depart' => $depart,
            'arrivee' => $arrivee
        ]);

        $fermetures = (int) $stmt->fetchColumn();

        return $fermetures === 0;
    }
}