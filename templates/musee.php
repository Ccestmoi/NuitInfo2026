<?php

declare(strict_types=1);

/** @var string $profil @var array $salles */

$enfant = $profil === 'enfant';
?>
<section class="musee">
    <h1><?= e(t('musee_titre')) ?></h1>
    <p><?= e(t('musee_intro')) ?></p>
    <ol class="timeline">
        <?php foreach ($salles as $salle): ?>
            <li class="artefact">
                <?php if ($enfant): ?>
                    <span class="icone" aria-hidden="true"><?= e($salle['icone']) ?></span>
                <?php endif; ?>
                <span class="annee"><?= (int) $salle['annee'] ?></span>
                <h2><a href="?page=salle&amp;id=<?= (int) $salle['annee'] ?>"><?= e(champ($salle, 'titre')) ?></a></h2>
                <p><?= e(champ($salle, $enfant ? 'enfant' : 'desc')) ?></p>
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
