<?php
declare(strict_types=1);

namespace Bungalows;

final class Fidelite
{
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
