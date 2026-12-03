<?php

declare(strict_types=1);

/**
 * Génère les fichiers de l'audioguide (assets/audio/*.m4a) pour chaque salle,
 * en FR/EN et pour les publics enfant/adulte, avec la synthèse vocale de macOS.
 *
 * Usage (sur un Mac) : php scripts/audioguide.php [--tout]
 * À relancer après chaque modification des textes dans src/data.php,
 * puis committer les fichiers audio générés.
 *
 * Seuls les fichiers absents ou dont le texte a changé sont régénérés
 * (empreintes dans scripts/audioguide-empreintes.json) : l'encodeur ne
 * produit jamais deux fois les mêmes octets, tout régénérer alourdirait
 * le dépôt à chaque lancement. --tout force la régénération complète.
 */

require dirname(__DIR__) . '/src/data.php';
require dirname(__DIR__) . '/src/audioguide.php';

if (trim((string) shell_exec('command -v say')) === '') {
    fwrite(STDERR, "Commande `say` introuvable : ce script doit être lancé sur macOS.\n");
    exit(1);
}

$racine = dirname(__DIR__);
$voix = ['fr' => 'Thomas', 'en' => 'Daniel'];
$tout = in_array('--tout', $argv, true);
$fichierEmpreintes = __DIR__ . '/audioguide-empreintes.json';
$empreintes = is_file($fichierEmpreintes)
    ? json_decode((string) file_get_contents($fichierEmpreintes), true, 512, JSON_THROW_ON_ERROR)
    : [];
$tmp = tempnam(sys_get_temp_dir(), 'audioguide');
$generes = 0;

foreach (salles() as $salle) {
    foreach ($voix as $lang => $voixLang) {
        foreach (['adulte', 'enfant'] as $profil) {
            $chemin = fichier_audioguide($salle['annee'], $lang, $profil);
            $sortie = $racine . '/' . $chemin;
            $texte = texte_audioguide($salle, $lang, $profil);
            $empreinte = hash('sha256', $voixLang . "\n" . $texte);

            if (!$tout && is_file($sortie) && ($empreintes[$chemin] ?? null) === $empreinte) {
                continue;
            }
            if (!is_dir(dirname($sortie))) {
                mkdir(dirname($sortie), 0755, true);
            }
            file_put_contents($tmp, $texte);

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
            $empreintes[$chemin] = $empreinte;
            $generes++;
            printf("%-40s %5d Ko\n", basename($sortie), (int) round(filesize($sortie) / 1024));
        }
    }
}

unlink($tmp);
ksort($empreintes);
file_put_contents($fichierEmpreintes, json_encode($empreintes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
echo $generes === 0 ? "Audioguide déjà à jour.\n" : "$generes fichier(s) généré(s).\n";
