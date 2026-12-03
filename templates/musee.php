<?php

declare(strict_types=1);

/** @var string $lang @var array $salles */
?>
<section class="musee">
    <h1><?= e(t('musee_titre')) ?></h1>
    <p><?= e(t('musee_intro')) ?></p>
    <ol class="timeline">
        <?php foreach ($salles as $salle): ?>
            <li class="artefact">
                <span class="annee"><?= (int) $salle['annee'] ?></span>
                <h2><a href="?page=salle&amp;id=<?= (int) $salle['annee'] ?>"><?= e($lang === 'en' ? $salle['titre_en'] : $salle['titre_fr']) ?></a></h2>
                <p><?= e($lang === 'en' ? $salle['desc_en'] : $salle['desc_fr']) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
