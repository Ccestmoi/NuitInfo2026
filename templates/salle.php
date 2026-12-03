<?php

declare(strict_types=1);

/** @var string $lang @var array $salle @var int $salleIndex @var array $salles */

$nbSalles = count($salles);
$precedent = $salleIndex > 0 ? $salleIndex - 1 : null;
$suivant = $salleIndex < $nbSalles - 1 ? $salleIndex + 1 : null;
?>
<section class="salle-detail">
    <p><a class="btn btn-secondaire" href="?page=musee"><?= e(t('salle_retour')) ?></a></p>
    <article class="artefact artefact-detail">
        <span class="annee"><?= (int) $salle['annee'] ?></span>
        <h1><?= e($lang === 'en' ? $salle['titre_en'] : $salle['titre_fr']) ?></h1>
        <p><?= e($lang === 'en' ? $salle['desc_en'] : $salle['desc_fr']) ?></p>
    </article>
    <nav class="salle-nav" aria-label="<?= e(t('musee_titre')) ?>">
        <?php if ($precedent !== null): ?>
            <a class="btn" href="?page=salle&amp;i=<?= $precedent ?>">&larr; <?= e(t('salle_precedente')) ?></a>
        <?php endif; ?>
        <?php if ($suivant !== null): ?>
            <a class="btn" href="?page=salle&amp;i=<?= $suivant ?>"><?= e(t('salle_suivante')) ?> &rarr;</a>
        <?php endif; ?>
    </nav>
</section>
