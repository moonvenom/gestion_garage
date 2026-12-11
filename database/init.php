<?php

declare(strict_types=1);

/**
 * Initialisation de la base de donnees SQLite.
 *
 * Usage : php database/init.php
 *
 * Le script supprime la base existante puis la reconstruit a partir de
 * schema.sql et seed.sql. Il est reserve a la ligne de commande.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Ce script doit etre execute en ligne de commande.');
}

$databaseDir = __DIR__;
$databaseFile = $databaseDir . DIRECTORY_SEPARATOR . 'database.sqlite';
$schemaFile = $databaseDir . DIRECTORY_SEPARATOR . 'schema.sql';
$seedFile = $databaseDir . DIRECTORY_SEPARATOR . 'seed.sql';

foreach ([$schemaFile, $seedFile] as $file) {
    if (!is_readable($file)) {
        fwrite(STDERR, "Fichier introuvable ou illisible : {$file}" . PHP_EOL);
        exit(1);
    }
}

if (is_file($databaseFile) && !unlink($databaseFile)) {
    fwrite(STDERR, "Impossible de supprimer l'ancienne base : {$databaseFile}" . PHP_EOL);
    exit(1);
}

try {
    $pdo = new PDO('sqlite:' . $databaseFile, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec('PRAGMA foreign_keys = ON');

    foreach (['schema.sql' => $schemaFile, 'seed.sql' => $seedFile] as $label => $file) {
        $sql = file_get_contents($file);

        if ($sql === false) {
            throw new RuntimeException("Lecture impossible : {$file}");
        }

        $pdo->exec($sql);
        echo "OK : {$label}" . PHP_EOL;
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Erreur pendant l\'initialisation : ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}

echo 'Base creee : ' . $databaseFile . PHP_EOL;
echo 'Compte de demo : client@madapiece.test / Client1234' . PHP_EOL;
