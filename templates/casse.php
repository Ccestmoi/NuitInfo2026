<?php

declare(strict_types=1);

/** @var array $casseEtat @var array $casseGrille */

$e = $casseEtat;
?>
<section class="casse-section">
    <h1><?= e(t('casse_titre')) ?></h1>
    <p class="casse-intro"><?= e(t('casse_intro')) ?></p>

    <div class="casse-stats">
        <span class="stat"><?= e(t('quiz_score')) ?> : <?= (int) $e['score'] ?></span>
        <span class="stat"><?= e(t('casse_vies')) ?> : <?= (int) $e['vies'] ?></span>
        <span class="stat"><?= e(t('casse_niveau')) ?> : <?= (int) $e['niveau'] ?> / <?= CASSE_NIVEAUX_MAX ?></span>
    </div>

    <?php if ($e['dernierEvenement'] !== null): ?>
        <p class="casse-event" role="status"><?= e(t('casse_evenement_' . $e['dernierEvenement'])) ?></p>
    <?php endif; ?>

    <?php if ($e['termine']): ?>
        <div class="casse-fin <?= $e['perdu'] ? 'perdu' : 'gagne' ?>">
            <h2><?= e($e['perdu'] ? t('casse_perdu_titre') : t('casse_gagne_titre')) ?></h2>
            <p><?= e($e['perdu'] ? t('casse_perdu_desc') : t('casse_gagne_desc')) ?></p>
            <p><span class="score"><?= e(t('quiz_score')) ?> : <?= (int) $e['score'] ?></span></p>
            <p class="actions">
                <a class="btn" href="?page=casse&amp;action=reset"><?= e(t('casse_reset')) ?></a>
                <a class="btn btn-secondaire" href="?page=musee"><?= e(t('voir_musee')) ?></a>
            </p>
        </div>
    <?php else: ?>
        <div class="casse-board" role="img" aria-label="<?= e(t('casse_titre')) ?>">
            <?php foreach ($casseGrille as $cellule): ?>
                <?php $i = $cellule['y'] * CASSE_COLONNES + $cellule['x']; ?>
                <div class="casse-cell">
                    <?php if ($cellule['brique'] !== null): ?>
                        <div class="casse-brique l<?= (int) $cellule['y'] ?><?= $cellule['brique']['bonus'] ? ' bonus' : '' ?>" style="animation-delay: <?= (int) $i * 12 ?>ms">
                            <span><?= (int) $cellule['brique']['annee'] ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($cellule['raquette']): ?>
                        <div class="casse-raquette"></div>
                    <?php endif; ?>
                    <?php if ($cellule['balle']): ?>
                        <div class="casse-balle"></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="casse-bonus-info"><?= e(t('casse_bonus')) ?></p>
        <div class="casse-controles">
            <a class="btn btn-secondaire" href="?page=casse&amp;action=gauche">&larr; <?= e(t('casse_gauche')) ?></a>
            <a class="btn" href="?page=casse&amp;action=lancer"><?= e(t('casse_lancer')) ?></a>
            <a class="btn btn-secondaire" href="?page=casse&amp;action=droite"><?= e(t('casse_droite')) ?> &rarr;</a>
            <a class="tool" href="?page=casse&amp;action=reset"><?= e(t('casse_reset')) ?></a>
        </div>
    <?php endif; ?>
</section>
