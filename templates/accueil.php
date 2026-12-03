<?php

declare(strict_types=1);

/** @var string $lang */

$defis = [
    ['cle' => 'defi_php', 'desc' => 'defi_php_desc'],
    ['cle' => 'defi_casse', 'desc' => 'defi_casse_desc'],
    ['cle' => 'defi_eurotunnel', 'desc' => 'defi_eurotunnel_desc'],
    ['cle' => 'defi_tps', 'desc' => 'defi_tps_desc'],
    ['cle' => 'defi_redbull', 'desc' => 'defi_redbull_desc'],
];
?>
<section class="hero">
    <p class="sous-titre"><?= e(t('sous_titre')) ?></p>
    <h1><?= e(t('titre')) ?></h1>
    <p class="tagline"><?= e(t('tagline')) ?></p>
    <p><?= e(t('intro')) ?></p>
    <p><a class="btn" href="?page=musee"><?= e(t('cta_musee')) ?></a></p>
</section>

<section id="defis" class="defis">
    <h2><?= e(t('defis_titre')) ?></h2>
    <div class="cards">
        <?php foreach ($defis as $defi): ?>
            <article class="card">
                <h3><?= e(t($defi['cle'])) ?></h3>
                <p><?= e(t($defi['desc'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
