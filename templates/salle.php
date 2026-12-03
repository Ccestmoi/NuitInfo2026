<?php

declare(strict_types=1);

/** @var string $lang @var array $salles @var array $salle */

// Salles voisines pour la navigation précédente / suivante
$annees = array_column($salles, 'annee');
$position = array_search($salle['annee'], $annees, true);
$precedente = $salles[$position - 1] ?? null;
$suivante = $salles[$position + 1] ?? null;

$champ = static fn (array $item, string $cle): string => $item[$cle . '_' . $lang] ?? $item[$cle . '_fr'];
?>
<section class="salle">
    <p><a href="?page=musee">← <?= e(t('retour_musee')) ?></a></p>

    <p class="sous-titre"><?= e(t('salle')) ?> <?= (int) $salle['annee'] ?></p>
    <h1><?= e($champ($salle, 'titre')) ?></h1>
    <p class="tagline"><?= e($champ($salle, 'desc')) ?></p>

    <h2><?= e(t('salle_artefacts')) ?></h2>
    <ul class="timeline">
        <?php foreach ($salle['artefacts'] as $artefact): ?>
            <li class="artefact">
                <span class="annee"><?= (int) $artefact['annee'] ?></span>
                <h3><?= e($champ($artefact, 'titre')) ?></h3>
                <p><?= e($champ($artefact, 'desc')) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>

    <nav class="salle-nav" aria-label="<?= e(t('salle_navigation')) ?>">
        <?php if ($precedente !== null): ?>
            <a class="btn" href="?page=salle&amp;id=<?= (int) $precedente['annee'] ?>">← <?= e(t('salle_precedente')) ?> (<?= (int) $precedente['annee'] ?>)</a>
        <?php endif; ?>
        <?php if ($suivante !== null): ?>
            <a class="btn suivante" href="?page=salle&amp;id=<?= (int) $suivante['annee'] ?>"><?= e(t('salle_suivante')) ?> (<?= (int) $suivante['annee'] ?>) →</a>
        <?php endif; ?>
    </nav>
</section>
