<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    private const SEUIL_JOURS = 7;
    private const POURCENTAGE = 30;
    private const PAS_ARRONDI = 1000;

    public static function calculer(int $net, string $jour, string $arrivee): int
    {
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);

        if ($joursAvantArrivee < self::SEUIL_JOURS) {
            return $net;
        }

        $acompteArrondi = intdiv(
            $net * self::POURCENTAGE + 99999,
            100000
        ) * self::PAS_ARRONDI;

        return min($acompteArrondi, $net);
    }
}
