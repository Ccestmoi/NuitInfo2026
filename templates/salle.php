<?php

declare(strict_types=1);

/** @var string $lang @var string $profil @var string $degrade @var array $salles @var array $salle */

// Salles voisines pour la navigation précédente / suivante
$annees = array_column($salles, 'annee');
$position = array_search($salle['annee'], $annees, true);
$precedente = $salles[$position - 1] ?? null;
$suivante = $salles[$position + 1] ?? null;

$enfant = $profil === 'enfant';
$audio = fichier_audioguide($salle['annee'], $lang, $profil);
?>
<section class="salle">
    <p><a href="?page=musee">← <?= e(t('retour_musee')) ?></a></p>

    <p class="sous-titre"><?= e(t('salle')) ?> <?= (int) $salle['annee'] ?></p>
    <?php if ($enfant): ?>
        <p class="icone-salle" role="img" aria-label="<?= e(champ($salle, 'titre')) ?>"><?= e($salle['icone']) ?></p>
    <?php endif; ?>
    <h1><?= e(champ($salle, 'titre')) ?></h1>
    <p class="tagline"><?= e(champ($salle, $enfant ? 'enfant' : 'desc')) ?></p>

    <?php if ($degrade !== 'faible' && is_file(dirname(__DIR__) . '/' . $audio)): ?>
        <!-- Mode bas débit (« signal tunnel ») : l'audioguide audio est retiré, la transcription suffit -->
        <aside class="audioguide" aria-labelledby="audioguide-titre">
            <h2 id="audioguide-titre"><?= e(t('audioguide')) ?></h2>
            <!-- preload="none" : rien n'est téléchargé avant d'appuyer sur lecture (Red Bull) -->
            <audio controls preload="none" src="<?= e($audio) ?>"></audio>
            <p class="audioguide-note"><?= e(t('audioguide_transcription')) ?></p>
        </aside>
    <?php endif; ?>

    <h2><?= e(t('salle_artefacts')) ?></h2>
    <ul class="timeline">
        <?php foreach ($salle['artefacts'] as $artefact): ?>
            <li class="artefact">
                <?php if ($enfant): ?>
                    <span class="icone" aria-hidden="true"><?= e($artefact['icone']) ?></span>
                <?php endif; ?>
                <span class="annee"><?= (int) $artefact['annee'] ?></span>
                <h3><?= e(champ($artefact, 'titre')) ?></h3>
                <p><?= e(champ($artefact, $enfant ? 'enfant' : 'desc')) ?></p>
                <?php if (!$enfant): ?>
                    <details>
                        <summary><?= e(t('en_savoir_plus')) ?></summary>
                        <p><?= e(champ($artefact, 'detail')) ?></p>
                    </details>
                <?php endif; ?>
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
