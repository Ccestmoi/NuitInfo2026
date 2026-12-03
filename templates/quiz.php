<?php

declare(strict_types=1);

/** @var string $lang @var array $quizEtat @var array $quizQuestions @var array|null $quizResultat */

$total = count($quizQuestions);
$cleQ = $lang === 'en' ? 'q_en' : 'q_fr';
$cleR = $lang === 'en' ? 'r_en' : 'r_fr';
$cleFait = $lang === 'en' ? 'fait_en' : 'fait_fr';
$dernier = $quizEtat['dernier'];
?>
<section class="quiz-section">
    <h1 data-i18n="quiz_titre"><?= e(t('quiz_titre')) ?></h1>

    <?php if ($quizEtat['termine']): ?>
        <?php
        $score = $quizEtat['score'];
        $precision = (int) round(100 * $score / max($total, 1));
        $rang = quiz_rang($score, $total);
        ?>
        <div class="quiz quiz-resultats">
            <h2 class="quiz-resultats-titre" data-i18n="quiz_resultats_titre"><?= e(t('quiz_resultats_titre')) ?></h2>

            <div class="passe-musee tier-<?= (int) $rang ?>">
                <span class="passe-hublot" aria-hidden="true">
                    <svg width="34" height="34" viewBox="0 0 32 32"><circle cx="16" cy="16" r="11" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="16" cy="16" r="4.5" fill="currentColor"/></svg>
                </span>
                <span class="passe-corps">
                    <strong><?= e(t('quiz_passe')) ?></strong>
                    <span class="passe-rang"><?= e(t('quiz_rang_' . $rang)) ?></span>
                    <span class="passe-score"><?= (int) $score ?> / <?= (int) $total ?> · <?= e(t('quiz_precision')) ?> : <?= $precision ?> %</span>
                </span>
            </div>

            <p class="quiz-rang-desc"><?= e(t('quiz_rang_' . $rang . '_desc')) ?></p>
            <p><span class="score"><span data-i18n="quiz_score"><?= e(t('quiz_score')) ?></span> : <?= (int) $score ?> / <?= (int) $total ?></span></p>

            <h3 class="quiz-revoir-titre" data-i18n="quiz_revoir"><?= e(t('quiz_revoir')) ?></h3>
            <ol class="quiz-recap">
                <?php foreach ($quizQuestions as $i => $q): ?>
                    <?php $rep = $quizEtat['reponses'][$i] ?? null; ?>
                    <li class="recap-item <?= $rep !== null && $rep['bonne'] ? 'bonne' : 'mauvaise' ?>">
                        <p class="recap-q"><?= (int) ($i + 1) ?>. <?= e($q[$cleQ]) ?></p>
                        <?php if ($rep !== null): ?>
                            <p class="recap-r"><span data-i18n="quiz_votre_reponse"><?= e(t('quiz_votre_reponse')) ?></span> : <strong><?= e($q[$cleR][$rep['choix']]) ?></strong>
                                <?php if (!$rep['bonne']): ?> — <span data-i18n="quiz_bonne_reponse"><?= e(t('quiz_bonne_reponse')) ?></span> : <strong><?= e($q[$cleR][$q['bonne']]) ?></strong><?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <p class="recap-fait"><span data-i18n="quiz_fait"><?= e(t('quiz_fait')) ?></span> <?= e($q[$cleFait]) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>

            <p class="actions">
                <a class="btn" href="?page=quiz&amp;quiz=reset" data-i18n="quiz_rejouer"><?= e(t('quiz_rejouer')) ?></a>
                <a class="btn btn-secondaire" href="?page=musee" data-i18n="voir_musee"><?= e(t('voir_musee')) ?></a>
            </p>
        </div>

    <?php elseif ($quizEtat['en_attente'] && $dernier !== null): ?>
        <?php
        $qD = $quizQuestions[$dernier['q']];
        $estDerniere = $dernier['q'] >= $total - 1;
        $progression = (int) round(100 * ($dernier['q'] + 1) / max($total, 1));
        ?>
        <div class="quiz quiz-feedback">
            <p class="quiz-progres" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $progression ?>">
                <span class="quiz-progres-bar" style="--p: <?= $progression / 100 ?>"></span>
            </p>
            <p class="quiz-etape"><span data-i18n="quiz_question"><?= e(t('quiz_question')) ?></span> <?= (int) ($dernier['q'] + 1) ?> / <?= (int) $total ?></p>
            <p class="resultat <?= $dernier['bonne'] ? 'bonne' : 'mauvaise' ?>">
                <span data-i18n="<?= $dernier['bonne'] ? 'quiz_bonne' : 'quiz_mauvaise' ?>"><?= e($dernier['bonne'] ? t('quiz_bonne') : t('quiz_mauvaise')) ?></span>
            </p>
            <fieldset class="quiz-recap-question">
                <legend><?= e($qD[$cleQ]) ?></legend>
                <ul class="quiz-options">
                    <?php foreach ($qD[$cleR] as $i => $rep): ?>
                        <?php
                        $classes = [];
                        if ($i === $qD['bonne']) {
                            $classes[] = 'opt-bonne';
                        }
                        if ($i === $dernier['choix']) {
                            $classes[] = $dernier['bonne'] ? 'opt-choisie-bonne' : 'opt-choisie-mauvaise';
                        }
                        ?>
                        <li class="<?= implode(' ', $classes) ?>">
                            <?= e($rep) ?>
                            <?php if ($i === $dernier['choix']): ?> — <span data-i18n="quiz_votre_reponse"><?= e(t('quiz_votre_reponse')) ?></span><?php endif; ?>
                            <?php if ($i === $qD['bonne']): ?> — <span data-i18n="quiz_bonne_reponse"><?= e(t('quiz_bonne_reponse')) ?></span><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </fieldset>
            <p class="quiz-fait"><strong data-i18n="quiz_fait"><?= e(t('quiz_fait')) ?></strong> <?= e($qD[$cleFait]) ?></p>
            <p><a class="btn" href="?page=quiz&amp;quiz=suite"><span data-i18n="<?= $estDerniere ? 'quiz_voir_resultats' : 'quiz_suivant' ?>"><?= e($estDerniere ? t('quiz_voir_resultats') : t('quiz_suivant')) ?></span></a></p>
        </div>

    <?php else: ?>
        <?php
        $qIndex = min($quizEtat['index'], $total - 1);
        $q = $quizQuestions[$qIndex];
        $progression = (int) round(100 * $qIndex / max($total, 1));
        ?>
        <div class="quiz">
            <p class="quiz-progres" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $progression ?>">
                <span class="quiz-progres-bar" style="--p: <?= $progression / 100 ?>"></span>
            </p>
            <p><span class="score"><span data-i18n="quiz_score"><?= e(t('quiz_score')) ?></span> : <?= (int) $quizEtat['score'] ?></span>
                — <span data-i18n="quiz_question"><?= e(t('quiz_question')) ?></span> <?= (int) ($qIndex + 1) ?> / <?= (int) $total ?></p>
            <form method="post" action="?page=quiz">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <fieldset>
                    <legend><?= e($q[$cleQ]) ?></legend>
                    <?php foreach ($q[$cleR] as $i => $rep): ?>
                        <label>
                            <input type="radio" name="reponse" value="<?= (int) $i ?>" required>
                            <?= e($rep) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
                <p><button class="btn" type="submit" data-i18n="quiz_valider"><?= e(t('quiz_valider')) ?></button></p>
            </form>
        </div>
    <?php endif; ?>
</section>
