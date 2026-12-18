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

    // Compter en une seule requête les réservations et fermetures en conflit.
    public function nombreReservationsEnConflit(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationAIgnorer = null
    ): int {

        $sql = "SELECT COUNT(*) FROM (
                    SELECT id FROM reservation
                    WHERE id_bungalow = :id_bungalow_reservation
                      AND statut = 'CONFIRMEE'
                      AND arrivee < :depart_reservation
                      AND depart > :arrivee_reservation
                      AND (:id_ignorer_a IS NULL OR id <> :id_ignorer_b)
                    UNION ALL
                    SELECT id FROM fermeture
                    WHERE id_bungalow = :id_bungalow_fermeture
                      AND debut < :depart_fermeture
                      AND fin > :arrivee_fermeture
                ) AS conflits";

        $params = [
            'id_bungalow_reservation' => $idBungalow,
            'depart_reservation' => $depart,
            'arrivee_reservation' => $arrivee,
            'id_ignorer_a' => $idReservationAIgnorer,
            'id_ignorer_b' => $idReservationAIgnorer,
            'id_bungalow_fermeture' => $idBungalow,
            'depart_fermeture' => $depart,
            'arrivee_fermeture' => $arrivee,
        ];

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

        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null || $depart <= $arrivee) {
            return false;
        }

        return $this->nombreReservationsEnConflit(
            $idBungalow, $arrivee, $depart, $idReservationAIgnorer
        ) === 0;
    }
}
