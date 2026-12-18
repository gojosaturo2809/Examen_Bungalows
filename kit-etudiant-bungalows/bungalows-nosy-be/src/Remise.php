<?php
declare(strict_types=1);

namespace Bungalows;

final class Remise
{
    public static function choisir(
        int $sousTotal,
        int $pctLongueDuree,
        int $pctFidelite
    ): array {
        if ($pctLongueDuree === 0 && $pctFidelite === 0) {
            return [
                'type' => 'aucune',
                'pourcentage' => 0,
                'montant' => 0,
            ];
        }

        if ($pctLongueDuree >= $pctFidelite) {
            $type = 'longue durée';
            $pourcentage = $pctLongueDuree;
        } else {
            $type = 'fidélité';
            $pourcentage = $pctFidelite;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage + 50, 100),
        ];
    }
}
