<?php
declare(strict_types=1);

namespace Bungalows;

final class Taxe
{
    private const MONTANT_PAR_ADULTE_PAR_NUIT = 2000;
    private const NOMBRE_MAX_NUITS_TAXEES = 7;

    public static function calculer(int $adultes, int $nbNuits): int
    {
        return self::MONTANT_PAR_ADULTE_PAR_NUIT
            * $adultes
            * min($nbNuits, self::NOMBRE_MAX_NUITS_TAXEES);
    }
}
