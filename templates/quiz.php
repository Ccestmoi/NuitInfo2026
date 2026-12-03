<?php

declare(strict_types=1);

/** @var string $lang @var array $quizEtat @var array $quizQuestions @var array|null $quizResultat */

$termine = $quizEtat['index'] >= count($quizQuestions);
$q = $quizQuestions[min($quizEtat['index'], count($quizQuestions) - 1)];
$cleQ = $lang === 'en' ? 'q_en' : 'q_fr';
$cleR = $lang === 'en' ? 'r_en' : 'r_fr';
?>
<section class="quiz-section">
    <h1><?= e(t('quiz_titre')) ?></h1>

    <?php if ($termine): ?>
        <div class="quiz">
            <p class="resultat bonne"><?= e(t('quiz_termine')) ?></p>
            <p><span class="score"><?= e(t('quiz_score')) ?> : <?= (int) $quizEtat['score'] ?> / <?= count($quizQuestions) ?></span></p>
            <p><a class="btn" href="?page=quiz&amp;quiz=reset"><?= e(t('quiz_recommencer')) ?></a></p>
        </div>
    <?php else: ?>
        <div class="quiz">
            <?php if ($quizResultat !== null): ?>
                <p class="resultat <?= $quizResultat['bonne'] ? 'bonne' : 'mauvaise' ?>">
                    <?= e($quizResultat['bonne'] ? t('quiz_bonne') : t('quiz_mauvaise')) ?>
                </p>
            <?php endif; ?>
            <p><span class="score"><?= e(t('quiz_score')) ?> : <?= (int) $quizEtat['score'] ?></span>
                — <?= e(t('quiz_question')) ?> <?= (int) $quizEtat['index'] + 1 ?> / <?= count($quizQuestions) ?></p>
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
                <p><button class="btn" type="submit"><?= e(t('quiz_valider')) ?></button></p>
            </form>
        </div>
    <?php endif; ?>
</section>
