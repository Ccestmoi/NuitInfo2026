<?php

declare(strict_types=1);

/** @var string $lang @var array $salles */
?>
<section class="musee">
    <h1><?= e(t('musee_titre')) ?></h1>
    <p><?= e(t('musee_intro')) ?></p>
    <ol class="timeline">
        <?php foreach ($salles as $i => $salle): ?>
            <li class="artefact">
                <a class="artefact-lien" href="?page=salle&amp;i=<?= (int) $i ?>">
                    <span class="annee"><?= (int) $salle['annee'] ?></span>
                    <h2><?= e($lang === 'en' ? $salle['titre_en'] : $salle['titre_fr']) ?></h2>
                    <p><?= e($lang === 'en' ? $salle['desc_en'] : $salle['desc_fr']) ?></p>
                </a>
            </li>
        <?php endforeach; ?>
    </ol>

    <aside class="musee-cta">
        <h2><?= e(t('musee_cta_titre')) ?></h2>
        <p><?= e(t('musee_cta_desc')) ?></p>
        <p class="actions">
            <a class="btn" href="?page=quiz"><?= e(t('nav_quiz')) ?></a>
            <a class="btn btn-secondaire" href="?page=casse"><?= e(t('nav_casse')) ?></a>
        </p>
    </aside>
</section>
