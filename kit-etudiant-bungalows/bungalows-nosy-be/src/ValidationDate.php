<?php
namespace Bungalows;

use DateTime;

class ValidationDate
{
    /**
     * Vérifie qu'une date est réelle et respecte AAAA-MM-JJ.
     */
    public static function estDateReelle(string $date): bool
    {
        $objet = DateTime::createFromFormat('!Y-m-d', $date);

        return $objet !== false
            && $objet->format('Y-m-d') === $date
            && DateTime::getLastErrors() === false;
    }

    /**
     * Vérifie que l'arrivée n'est pas antérieure à la date du jour.
     */
    public static function arriveeValide(
        string $arrivee,
        string $jour
    ): bool {
        if (!self::estDateReelle($arrivee)
            || !self::estDateReelle($jour)) {
            return false;
        }

        return $arrivee >= $jour;
    }

    /**
     * Vérifie la validité de toute la période.
     */
    public static function periodeValide(
        string $arrivee,
        string $depart,
        string $jour
    ): bool {
        if (!self::arriveeValide($arrivee, $jour)) {
            return false;
        }

        if (!self::estDateReelle($depart)) {
            return false;
        }

        return $depart > $arrivee;
    }
}
