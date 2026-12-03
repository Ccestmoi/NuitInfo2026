<?php

declare(strict_types=1);
?>
<section class="erreur">
    <svg class="erreur-navire" viewBox="0 0 120 64" width="120" height="64" aria-hidden="true">
        <rect class="navire-cabine" x="38" y="14" width="44" height="14" rx="2"/>
        <rect class="navire-cabine" x="48" y="6" width="24" height="8" rx="2"/>
        <path class="navire-coque" d="M8 34 C 30 26, 90 26, 112 34 L112 46 L8 46 Z"/>
        <circle class="navire-hublot" cx="34" cy="37" r="3.5"/>
        <circle class="navire-hublot" cx="60" cy="37" r="3.5"/>
        <circle class="navire-hublot" cx="86" cy="37" r="3.5"/>
        <path class="navire-vague" d="M4 54 q8 -6 16 0 t16 0 t16 0 t16 0 t16 0 t16 0" fill="none"/>
    </svg>
    <h1>404</h1>
    <p><?= e(t('erreur_404')) ?></p>
    <p><a class="btn" href="?page=accueil"><?= e(t('retour_accueil')) ?></a></p>
</section>
