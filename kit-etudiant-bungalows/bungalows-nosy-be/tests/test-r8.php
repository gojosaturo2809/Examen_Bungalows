<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;

$devis = new Devis(Base::enMemoire());
$cas = [
    ['6 nuits, aucune remise', 6, 700000, 0, 0],
    ['7 nuits, 10 %', 7, 700000, 10, 70000],
    ['13 nuits, 10 %', 13, 700000, 10, 70000],
    ['14 nuits, 15 %', 14, 1400000, 15, 210000],
    ['arrondi au plus proche', 7, 105, 10, 11],
];

$echecs = 0;
foreach ($cas as [$nom, $nuits, $sousTotal, $pourcentageAttendu, $montantAttendu]) {
    $remise = $devis->calculerRemiseLongueDuree($nuits, $sousTotal);
    $ok = $remise['pourcentage'] === $pourcentageAttendu
        && $remise['montant'] === $montantAttendu
        && $sousTotal - $remise['montant'] >= 0;

    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
