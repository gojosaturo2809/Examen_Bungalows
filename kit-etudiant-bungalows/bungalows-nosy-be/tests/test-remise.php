<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remise;

$cas = [
    ['exemple C', 1332000, 10, 8, 'longue durée', 10, 133200],
    ['exemple D', 936000, 0, 8, 'fidélité', 8, 74880],
    ['exemple D2', 936000, 0, 5, 'fidélité', 5, 46800],
    ['exemple F', 3700000, 15, 8, 'longue durée', 15, 555000],
    ['égalité à 10 %', 100000, 10, 10, 'longue durée', 10, 10000],
    ['égalité à 5 %', 100000, 5, 5, 'longue durée', 5, 5000],
    ['aucune remise', 100000, 0, 0, 'aucune', 0, 0],
    ['arrondi entier', 105, 0, 5, 'fidélité', 5, 5],
];

$echecs = 0;
foreach ($cas as [$nom, $sousTotal, $pctLongue, $pctFidelite, $typeAttendu, $pctAttendu, $montantAttendu]) {
    $obtenu = Remise::choisir($sousTotal, $pctLongue, $pctFidelite);
    $ok = $obtenu === [
        'type' => $typeAttendu,
        'pourcentage' => $pctAttendu,
        'montant' => $montantAttendu,
    ];

    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
