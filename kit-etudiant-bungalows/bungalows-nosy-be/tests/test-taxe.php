<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Taxe;

$cas = [
    ['exemple A : 2 adultes, 3 nuits', 2, 3, 12000],
    ['exemple B : 2 adultes, 7 nuits', 2, 7, 28000],
    ['exemple F : 2 adultes, 14 nuits plafonnées', 2, 14, 28000],
    ['exemple D : 3 adultes, 5 nuits, enfant exonéré', 3, 5, 30000],
    ['exemples D2 et E : 2 adultes, 5 nuits', 2, 5, 20000],
    ['exemple H : 2 adultes, 6 nuits', 2, 6, 24000],
    ['1 adulte, 8 nuits plafonnées', 1, 8, 14000],
    ['2 adultes, 30 nuits plafonnées', 2, 30, 28000],
];

$echecs = 0;
foreach ($cas as [$nom, $adultes, $nbNuits, $attendu]) {
    $obtenu = Taxe::calculer($adultes, $nbNuits);
    $ok = $obtenu === $attendu;

    echo ($ok ? '[PASS] ' : '[FAIL] ') . $nom . PHP_EOL;
    $echecs += $ok ? 0 : 1;
}

exit($echecs === 0 ? 0 : 1);
