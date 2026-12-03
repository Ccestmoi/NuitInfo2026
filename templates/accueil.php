<?php

declare(strict_types=1);

/** @var string $lang */

$defis = [
    ['cle' => 'defi_php', 'desc' => 'defi_php_desc'],
    ['cle' => 'defi_casse', 'desc' => 'defi_casse_desc'],
    ['cle' => 'defi_eurotunnel', 'desc' => 'defi_eurotunnel_desc', 'lien' => '?page=accueil&amp;traversee=start'],
    ['cle' => 'defi_tps', 'desc' => 'defi_tps_desc'],
    ['cle' => 'defi_redbull', 'desc' => 'defi_redbull_desc'],
];
?>
<section class="hero">
    <div class="hero-texte">
        <p class="sous-titre" data-i18n="sous_titre"><?= e(t('sous_titre')) ?></p>
        <h1 data-i18n="titre"><?= e(t('titre')) ?></h1>
        <p class="tagline" data-i18n="tagline"><?= e(t('tagline')) ?></p>
        <p data-i18n="intro"><?= e(t('intro')) ?></p>
        <p class="actions">
            <a class="btn" href="?page=musee" data-i18n="cta_musee"><?= e(t('cta_musee')) ?></a>
            <a class="btn btn-secondaire" href="?page=casse">🧱 <span data-i18n="casse_titre"><?= e(t('casse_titre')) ?></span></a>
            <a class="btn btn-secondaire" href="#defis" data-i18n="nav_defis"><?= e(t('nav_defis')) ?></a>
        </p>
    </div>
    <div class="hero-art" aria-hidden="true">
        <svg viewBox="0 0 420 470" xmlns="http://www.w3.org/2000/svg">
            <!-- lignes d'horizon -->
            <line class="trait" x1="14" y1="150" x2="406" y2="150"/>
            <line class="trait" x1="14" y1="162" x2="406" y2="162" opacity="0.6"/>
            <!-- soleil en hublot -->
            <circle class="soleil-disque" cx="318" cy="92" r="40"/>
            <circle class="anneau" cx="318" cy="92" r="55"/>
            <!-- façade moderniste à gradins -->
            <rect class="bat b1" x="34" y="212" width="84" height="208"/>
            <rect class="bat b2" x="118" y="168" width="106" height="252"/>
            <rect class="bat b2" x="140" y="146" width="62" height="22"/>
            <path class="bat b3" d="M224 420 V250 h64 a30 30 0 0 1 30 30 V420 Z"/>
            <rect class="bat b4" x="318" y="300" width="88" height="120"/>
            <!-- fenêtres en bandeaux (okna wstęgowe) -->
            <rect class="fen" x="130" y="186" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="212" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="238" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="264" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="290" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="316" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="342" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="368" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="130" y="394" width="82" height="7" rx="3.5"/>
            <rect class="fen" x="46" y="228" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="252" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="276" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="300" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="324" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="348" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="372" width="60" height="6" rx="3"/>
            <rect class="fen" x="46" y="396" width="60" height="6" rx="3"/>
            <rect class="fen" x="236" y="282" width="52" height="6" rx="3"/>
            <rect class="fen" x="236" y="306" width="52" height="6" rx="3"/>
            <rect class="fen" x="236" y="330" width="52" height="6" rx="3"/>
            <rect class="fen" x="236" y="354" width="52" height="6" rx="3"/>
            <rect class="fen" x="236" y="378" width="52" height="6" rx="3"/>
            <rect class="fen" x="236" y="402" width="52" height="6" rx="3"/>
            <rect class="fen2" x="330" y="316" width="64" height="6" rx="3"/>
            <rect class="fen2" x="330" y="340" width="64" height="6" rx="3"/>
            <rect class="fen2" x="330" y="364" width="64" height="6" rx="3"/>
            <rect class="fen2" x="330" y="388" width="64" height="6" rx="3"/>
            <!-- proue streamline devant la façade -->
            <path class="coque" d="M14 396 C 110 370, 310 370, 406 396 L406 420 L14 420 Z"/>
            <circle class="hublot-bateau" cx="210" cy="397" r="8"/>
            <!-- mer et vagues glissantes -->
            <rect class="mer" x="14" y="420" width="392" height="36"/>
            <g class="vagues">
                <path d="M14 432 q16 -8 32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0"/>
                <path d="M14 446 q16 -8 32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0 t32 0" opacity="0.55"/>
            </g>
            <line class="trait-fort" x1="14" y1="456" x2="406" y2="456"/>
        </svg>
    </div>
</section>

<section id="defis" class="defis">
    <h2 data-i18n="defis_titre"><?= e(t('defis_titre')) ?></h2>
    <div class="cards">
        <?php foreach ($defis as $idx => $defi): ?>
            <article class="card">
                <div class="card-corps">
                    <span class="card-num"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <h3 data-i18n="<?= e($defi['cle']) ?>"><?= e(t($defi['cle'])) ?></h3>
                    <p data-i18n="<?= e($defi['desc']) ?>"><?= e(t($defi['desc'])) ?></p>
                    <?php if (isset($defi['lien'])): ?>
                        <p class="card-cta"><a class="tool" href="<?= $defi['lien'] ?>"><span data-i18n="defi_cta"><?= e(t('defi_cta')) ?></span> &rarr;</a></p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
