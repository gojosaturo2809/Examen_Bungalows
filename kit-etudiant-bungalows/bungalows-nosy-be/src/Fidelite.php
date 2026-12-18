<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Fidelite
{
    public static function contientHauteSaison(array $coefficientsParNuit): bool
    {
        return in_array(150, $coefficientsParNuit, true);
    }

    public static function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $requete = $db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE LOWER(TRIM(email)) = :email
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );

        $requete->execute([
            'email' => strtolower(trim($email)),
            'jour' => $jour,
        ]);

        return (int) $requete->fetchColumn();
    }

    public static function pourcentage(int $nbSejoursTermines, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }

        if ($nbSejoursTermines >= 5) {
            return 8;
        }

        if ($nbSejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }

    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
