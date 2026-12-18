<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Acompte;

$cas = [
    ['exemple A', 612000, '2026-12-18', '2027-02-04', 184000],
    ['exemple B', 1198800, '2026-12-18', '2027-02-08', 360000],
    ['exemple D', 861120, '2026-12-18', '2027-02-08', 259000],
    ['exemple D2', 889200, '2026-12-18', '2027-02-08', 267000],
    ['exemple E, déjà multiple de 1 000', 1350000, '2026-12-18', '2027-07-13', 405000],
    ['exemple F', 3145000, '2026-12-18', '2027-03-01', 944000],
    ['exemple H', 1728000, '2026-12-18', '2027-12-28', 519000],
    ['exemple G, écart de 3 jours', 2340000, '2027-02-26', '2027-03-01', 2340000],
    ['écart de 6 jours, net entier', 100000, '2026-12-18', '2026-12-24', 100000],
    ['écart de 7 jours, 30 % arrondi', 100000, '2026-12-18', '2026-12-25', 30000],
    ['acompte plafonné au net de 1 000', 1000, '2026-12-18', '2027-01-01', 1000],
    ['acompte arrondi puis plafonné au net de 3', 3, '2026-12-18', '2027-01-01', 3],
];

$echecs = 0;
foreach ($cas as [$nom, $net, $jour, $arrivee, $attendu]) {
    $obtenu = Acompte::calculer($net, $jour, $arrivee);
    $ok = $obtenu === $attendu;

    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
