<?php

declare(strict_types=1);

try {
    $racine = __DIR__;
    $dossier = $racine . '/data';
    $destination = $dossier . '/bungalow.sqlite';

    // Création du dossier data s'il n'existe pas.
    if (!is_dir($dossier)) {
        mkdir($dossier, 0777, true);
    }

    // Éviter d'écraser une base existante.
    if (file_exists($destination) && filesize($destination) > 0) {
        throw new RuntimeException(
            "La base bungalow.sqlite existe déjà. Migration annulée."
        );
    }

    // Connexion à SQLite.
    $db = new PDO('sqlite:' . $destination);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec('PRAGMA foreign_keys = ON');

    // Fichiers à exécuter dans l'ordre.
    $fichiers = [
        'schema.sql',
        'schema_niveau2.sql',
        'schema_niveau3.sql',
        'seed.sql',
        'seed_niveau2.sql',
        'seed_niveau3.sql'
    ];

    $db->beginTransaction();

    foreach ($fichiers as $fichier) {

        $chemin = $racine . '/' . $fichier;

        if (!file_exists($chemin)) {
            throw new RuntimeException(
                "Fichier introuvable : " . $fichier
            );
        }

        $contenu = file_get_contents($chemin);

        if ($contenu === false) {
            throw new RuntimeException(
                "Impossible de lire : " . $fichier
            );
        }

        $db->exec($contenu);

        echo $fichier . " : exécuté avec succès.\n";
    }

    $db->commit();

    echo "\nMigration terminée avec succès !\n";
    echo "Base créée : " . $destination . "\n";

} catch (Throwable $e) {

    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    echo '<pre>';
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
    echo $e->getTraceAsString();
    echo '</pre>';
}