<?php

declare(strict_types=1);

/**
 * Garde-fou de la CI (défi Toyota, poka-yoke) : le rapport de couverture
 * versionné (coverage-artifacts/php/coverage.xml) est la seule source de
 * couverture de la Quality Factory Toyota, qui ne lance pas PHPUnit. S'il
 * n'est pas régénéré après un changement de PHP, SonarCloud compte le
 * nouveau code comme non couvert et le Quality Gate de main passe au rouge.
 *
 * On compare le rapport versionné à celui que la CI vient de produire,
 * ligne par ligne : couverte ou non (la date et le nombre de passages
 * changent à chaque exécution et sont ignorés).
 *
 * Fichier non chargé par le site (pas de require dans bootstrap.php).
 */

/**
 * Lignes d'un rapport Clover : ['fichier' => [n° de ligne => couverte]].
 *
 * @throws InvalidArgumentException si le contenu n'est pas un rapport Clover
 */
function couverture_lignes(string $xml): array
{
    $precedent = libxml_use_internal_errors(true);
    $rapport = simplexml_load_string($xml);
    libxml_use_internal_errors($precedent);
    if ($rapport === false || $rapport->getName() !== 'coverage') {
        throw new InvalidArgumentException('Rapport Clover illisible.');
    }

    $lignes = [];
    foreach ($rapport->xpath('//file') as $fichier) {
        $nom = (string) $fichier['name'];
        $lignes[$nom] = [];
        foreach ($fichier->line as $ligne) {
            $lignes[$nom][(int) $ligne['num']] = (int) $ligne['count'] > 0;
        }
        ksort($lignes[$nom]);
    }
    ksort($lignes);
    return $lignes;
}

/**
 * Différences entre le rapport versionné et le rapport frais :
 * ['fichier' => nombre de lignes différentes] (vide si à jour).
 */
function couverture_differences(array $versionne, array $frais): array
{
    $differences = [];
    foreach (array_unique(array_merge(array_keys($versionne), array_keys($frais))) as $fichier) {
        $a = $versionne[$fichier] ?? [];
        $b = $frais[$fichier] ?? [];
        $ecarts = 0;
        foreach (array_unique(array_merge(array_keys($a), array_keys($b))) as $ligne) {
            if (($a[$ligne] ?? null) !== ($b[$ligne] ?? null)) {
                $ecarts++;
            }
        }
        if ($ecarts > 0) {
            $differences[$fichier] = $ecarts;
        }
    }
    ksort($differences);
    return $differences;
}

/**
 * Point d'entrée du script CI : compare deux fichiers, écrit le verdict,
 * renvoie le code de sortie (0 = à jour, 1 = périmé, 2 = erreur).
 *
 * @param resource $sortie
 */
function couverture_verifier(string $fichierVersionne, string $fichierFrais, $sortie): int
{
    foreach ([$fichierVersionne, $fichierFrais] as $fichier) {
        if (!is_file($fichier)) {
            fwrite($sortie, "❌ Fichier introuvable : $fichier\n");
            return 2;
        }
    }
    try {
        $differences = couverture_differences(
            couverture_lignes((string) file_get_contents($fichierVersionne)),
            couverture_lignes((string) file_get_contents($fichierFrais))
        );
    } catch (InvalidArgumentException $e) {
        fwrite($sortie, '❌ ' . $e->getMessage() . "\n");
        return 2;
    }

    if ($differences === []) {
        fwrite($sortie, "✅ coverage-artifacts/php/coverage.xml est à jour.\n");
        return 0;
    }
    fwrite($sortie, "❌ coverage-artifacts/php/coverage.xml n'est pas à jour :\n");
    foreach ($differences as $fichier => $ecarts) {
        fwrite($sortie, "   - $fichier : $ecarts ligne(s) différente(s)\n");
    }
    fwrite($sortie, "→ Télécharge l'artefact « coverage-a-jour » de ce run (onglet Summary),\n"
        . "  mets-le dans coverage-artifacts/php/coverage.xml et commite-le\n"
        . "  (ou lance : bash scripts/coverage.sh).\n");
    return 1;
}
