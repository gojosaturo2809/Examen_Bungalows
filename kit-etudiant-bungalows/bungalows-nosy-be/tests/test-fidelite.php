<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Fidelite;

$casPourcentage = [
    ['0 séjours', 0, false, 0],
    ['1 séjour', 1, false, 0],
    ['2 séjours', 2, false, 5],
    ['4 séjours', 4, false, 5],
    ['5 séjours', 5, false, 8],
    ['6 séjours', 6, false, 8],
    ['5 séjours en haute saison', 5, true, 0],
];

$echecs = 0;
foreach ($casPourcentage as [$nom, $nbSejours, $hauteSaison, $attendu]) {
    $obtenu = Fidelite::pourcentage($nbSejours, $hauteSaison);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

$casMontant = [
    ['remise de 8 %', 936000, 8, 74880],
    ['remise de 5 %', 936000, 5, 46800],
    ['arrondi de 5,25 à 5', 105, 5, 5],
];

foreach ($casMontant as [$nom, $sousTotal, $pourcentage, $attendu]) {
    $obtenu = Fidelite::montant($sousTotal, $pourcentage);
    $ok = $obtenu === $attendu;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
