<?php

declare(strict_types=1);

/**
 * Génère les fichiers de l'audioguide (assets/audio/*.m4a) pour chaque salle,
 * en FR/EN et pour les publics enfant/adulte, avec la synthèse vocale de macOS.
 *
 * Usage (sur un Mac) : php scripts/audioguide.php
 * À relancer après chaque modification des textes dans src/data.php,
 * puis committer les fichiers audio générés.
 */

require dirname(__DIR__) . '/src/data.php';
require dirname(__DIR__) . '/src/audioguide.php';

if (trim((string) shell_exec('command -v say')) === '') {
    fwrite(STDERR, "Commande `say` introuvable : ce script doit être lancé sur macOS.\n");
    exit(1);
}

$racine = dirname(__DIR__);
$voix = ['fr' => 'Thomas', 'en' => 'Daniel'];
$tmp = tempnam(sys_get_temp_dir(), 'audioguide');

foreach (salles() as $salle) {
    foreach ($voix as $lang => $voixLang) {
        foreach (['adulte', 'enfant'] as $profil) {
            $sortie = $racine . '/' . fichier_audioguide($salle['annee'], $lang, $profil);
            if (!is_dir(dirname($sortie))) {
                mkdir(dirname($sortie), 0755, true);
            }
            file_put_contents($tmp, texte_audioguide($salle, $lang, $profil));

            // AAC mono 32 kb/s : léger (défi Red Bull) et lu par tous les navigateurs
            $commande = sprintf(
                'say -v %s -f %s -o %s --file-format=m4af --data-format=aac --channels=1 --bit-rate=32000 2>&1',
                escapeshellarg($voixLang),
                escapeshellarg($tmp),
                escapeshellarg($sortie)
            );
            exec($commande, $erreurs, $code);
            if ($code !== 0) {
                fwrite(STDERR, "ERREUR pour $sortie :\n" . implode("\n", $erreurs) . "\n");
                exit(1);
            }
            printf("%-40s %5d Ko\n", basename($sortie), (int) round(filesize($sortie) / 1024));
        }
    }
}

unlink($tmp);
