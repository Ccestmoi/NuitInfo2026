<?php

declare(strict_types=1);

/**
 * Scène cinématique « Passage dans le tunnel » (défi Eurotunnel).
 * 100 % SVG inline + CSS @keyframes (aucun JavaScript) : au chargement,
 * le soleil se couche, la lune se lève, les fenêtres s'allument en ambre
 * et le train LeShuttle plonge dans le portail du tunnel.
 * « Passer la scène » ferme la modale instantanément (case à cocher CSS),
 * « Continuer » avance à l'événement suivant (lien GET PHP).
 *
 * @var string $pageCourante
 */
?>
<div class="scene-cadre">
        <svg viewBox="0 0 1200 675" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <linearGradient id="cielJour" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#ffe3ae"/><stop offset="0.55" stop-color="#f6e7c8"/><stop offset="1" stop-color="#f6f1e6"/>
                </linearGradient>
                <linearGradient id="cielNuit" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#0b1220"/><stop offset="0.6" stop-color="#14213a"/><stop offset="1" stop-color="#1d2c47"/>
                </linearGradient>
                <clipPath id="clipPortail"><path d="M 952 560 V 392 A 108 108 0 0 1 1168 392 V 560 Z"/></clipPath>
            </defs>
            <rect class="ciel ciel-jour" x="0" y="0" width="1200" height="675" fill="url(#cielJour)"/>
            <rect class="ciel ciel-nuit" x="0" y="0" width="1200" height="675" fill="url(#cielNuit)"/>
            <g class="soleil">
                <circle cx="920" cy="150" r="52" fill="#e8a13c"/>
                <g fill="#e8a13c">
                    <rect x="914" y="66" width="12" height="26" rx="4"/>
                    <rect x="914" y="208" width="12" height="26" rx="4"/>
                    <rect x="836" y="144" width="26" height="12" rx="4"/>
                    <rect x="978" y="144" width="26" height="12" rx="4"/>
                    <rect x="860" y="90" width="11" height="24" rx="4" transform="rotate(-45 865 102)"/>
                    <rect x="969" y="90" width="11" height="24" rx="4" transform="rotate(45 974 102)"/>
                    <rect x="860" y="186" width="11" height="24" rx="4" transform="rotate(45 865 198)"/>
                    <rect x="969" y="186" width="11" height="24" rx="4" transform="rotate(-45 974 198)"/>
                </g>
            </g>
            <g class="lune">
                <path d="M 948 96 A 56 56 0 1 0 948 204 A 44 44 0 1 1 948 96 Z" fill="#f0e9d8"/>
                <circle cx="920" cy="150" r="70" fill="none" stroke="#f0e9d8" stroke-width="1.5" stroke-dasharray="3 9" opacity="0.6"/>
            </g>
            <g class="etoiles" fill="#f0e9d8">
                <circle cx="120" cy="80" r="3"/><circle cx="240" cy="140" r="2.4"/><circle cx="360" cy="60" r="2.8"/>
                <circle cx="480" cy="110" r="2.2"/><circle cx="600" cy="50" r="3"/><circle cx="720" cy="120" r="2.4"/>
                <circle cx="820" cy="60" r="2.2"/><circle cx="1080" cy="90" r="2.8"/><circle cx="1140" cy="170" r="2.2"/>
                <path d="M 300 200 l 5 10 l -10 0 Z"/><path d="M 660 170 l 5 10 l -10 0 Z"/><path d="M 1010 200 l 4 8 l -8 0 Z"/>
            </g>
            <rect class="mer" x="0" y="428" width="1200" height="52"/>
            <line class="horizon" x1="0" y1="428" x2="1200" y2="428"/>
            <g class="vagues-mer" fill="none" stroke-linecap="round">
                <path d="M 20 452 q 20 -9 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0"/>
                <path d="M 40 466 q 20 -8 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0 t 40 0" opacity="0.55"/>
            </g>
            <g class="phare">
                <path d="M 60 428 L 74 300 L 96 300 L 110 428 Z"/>
                <rect x="70" y="278" width="30" height="24" rx="4"/>
                <circle class="phare-luz" cx="85" cy="290" r="7"/>
                <path class="phare-faisceau" d="M 96 290 L 190 268 L 190 312 Z"/>
            </g>
            <g class="ville">
                <rect class="batiment b1" x="150" y="306" width="110" height="122"/>
                <path class="batiment b2" d="M 272 428 V 262 h 140 v 166 Z"/>
                <rect class="batiment b2b" x="300" y="236" width="84" height="26"/>
                <path class="batiment b3" d="M 424 428 V 288 a 26 26 0 0 1 26 -26 h 62 a 26 26 0 0 1 26 26 V 428 Z"/>
                <rect class="batiment b4" x="540" y="238" width="150" height="190"/>
                <rect class="batiment b4b" x="572" y="206" width="86" height="32"/>
                <path class="batiment b5" d="M 704 428 V 306 q 0 -44 44 -44 h 56 q 44 0 44 44 V 428 Z"/>
                <rect class="batiment b6" x="856" y="318" width="110" height="110"/>
            </g>
            <g class="fenetres">
                <rect class="fen" x="166" y="322" width="78" height="7" rx="3"/><rect class="fen" x="166" y="346" width="78" height="7" rx="3"/><rect class="fen" x="166" y="370" width="78" height="7" rx="3"/><rect class="fen" x="166" y="394" width="78" height="7" rx="3"/>
                <rect class="fen" x="288" y="280" width="108" height="7" rx="3"/><rect class="fen" x="288" y="304" width="108" height="7" rx="3"/><rect class="fen" x="288" y="328" width="108" height="7" rx="3"/><rect class="fen" x="288" y="352" width="108" height="7" rx="3"/><rect class="fen" x="288" y="376" width="108" height="7" rx="3"/><rect class="fen" x="288" y="400" width="108" height="7" rx="3"/>
                <rect class="fen" x="440" y="286" width="90" height="7" rx="3"/><rect class="fen" x="440" y="310" width="90" height="7" rx="3"/><rect class="fen" x="440" y="334" width="90" height="7" rx="3"/><rect class="fen" x="440" y="358" width="90" height="7" rx="3"/><rect class="fen" x="440" y="382" width="90" height="7" rx="3"/>
                <rect class="fen" x="556" y="256" width="118" height="7" rx="3"/><rect class="fen" x="556" y="280" width="118" height="7" rx="3"/><rect class="fen" x="556" y="304" width="118" height="7" rx="3"/><rect class="fen" x="556" y="328" width="118" height="7" rx="3"/><rect class="fen" x="556" y="352" width="118" height="7" rx="3"/><rect class="fen" x="556" y="376" width="118" height="7" rx="3"/><rect class="fen" x="556" y="400" width="118" height="7" rx="3"/>
                <circle class="hublot-fen" cx="748" cy="300" r="9"/><circle class="hublot-fen" cx="792" cy="300" r="9"/><circle class="hublot-fen" cx="748" cy="336" r="9"/><circle class="hublot-fen" cx="792" cy="336" r="9"/><circle class="hublot-fen" cx="748" cy="372" r="9"/><circle class="hublot-fen" cx="792" cy="372" r="9"/><circle class="hublot-fen" cx="770" cy="404" r="9"/>
                <rect class="fen" x="872" y="334" width="78" height="7" rx="3"/><rect class="fen" x="872" y="358" width="78" height="7" rx="3"/><rect class="fen" x="872" y="382" width="78" height="7" rx="3"/>
            </g>
            <!-- couche ambre des fenêtres, révélée par le CSS quand la nuit tombe -->
            <g class="fen-ambre">
                <rect class="fen-a" x="166" y="322" width="78" height="7" rx="3"/><rect class="fen-a" x="166" y="346" width="78" height="7" rx="3"/><rect class="fen-a" x="166" y="370" width="78" height="7" rx="3"/><rect class="fen-a" x="166" y="394" width="78" height="7" rx="3"/>
                <rect class="fen-a" x="288" y="280" width="108" height="7" rx="3"/><rect class="fen-a" x="288" y="304" width="108" height="7" rx="3"/><rect class="fen-a" x="288" y="328" width="108" height="7" rx="3"/><rect class="fen-a" x="288" y="352" width="108" height="7" rx="3"/><rect class="fen-a" x="288" y="376" width="108" height="7" rx="3"/><rect class="fen-a" x="288" y="400" width="108" height="7" rx="3"/>
                <rect class="fen-a" x="440" y="286" width="90" height="7" rx="3"/><rect class="fen-a" x="440" y="310" width="90" height="7" rx="3"/><rect class="fen-a" x="440" y="334" width="90" height="7" rx="3"/><rect class="fen-a" x="440" y="358" width="90" height="7" rx="3"/><rect class="fen-a" x="440" y="382" width="90" height="7" rx="3"/>
                <rect class="fen-a" x="556" y="256" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="280" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="304" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="328" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="352" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="376" width="118" height="7" rx="3"/><rect class="fen-a" x="556" y="400" width="118" height="7" rx="3"/>
                <circle class="hublot-a" cx="748" cy="300" r="9"/><circle class="hublot-a" cx="792" cy="300" r="9"/><circle class="hublot-a" cx="748" cy="336" r="9"/><circle class="hublot-a" cx="792" cy="336" r="9"/><circle class="hublot-a" cx="748" cy="372" r="9"/><circle class="hublot-a" cx="792" cy="372" r="9"/><circle class="hublot-a" cx="770" cy="404" r="9"/>
                <rect class="fen-a" x="872" y="334" width="78" height="7" rx="3"/><rect class="fen-a" x="872" y="358" width="78" height="7" rx="3"/><rect class="fen-a" x="872" y="382" width="78" height="7" rx="3"/>
            </g>
            <rect class="tablier" x="0" y="480" width="1200" height="195"/>
            <line class="rail" x1="0" y1="524" x2="1200" y2="524"/>
            <line class="rail" x1="0" y1="544" x2="1200" y2="544"/>
            <g class="traverses">
                <rect x="30" y="520" width="10" height="28"/><rect x="110" y="520" width="10" height="28"/><rect x="190" y="520" width="10" height="28"/><rect x="270" y="520" width="10" height="28"/><rect x="350" y="520" width="10" height="28"/><rect x="430" y="520" width="10" height="28"/><rect x="510" y="520" width="10" height="28"/><rect x="590" y="520" width="10" height="28"/><rect x="670" y="520" width="10" height="28"/><rect x="750" y="520" width="10" height="28"/><rect x="830" y="520" width="10" height="28"/><rect x="910" y="520" width="10" height="28"/><rect x="990" y="520" width="10" height="28"/><rect x="1070" y="520" width="10" height="28"/><rect x="1150" y="520" width="10" height="28"/>
            </g>
            <g class="portail">
                <path class="portail-corps" d="M 940 560 V 392 A 120 120 0 0 1 1180 392 V 560 Z"/>
                <path class="portail-ombre" d="M 952 560 V 392 A 108 108 0 0 1 1168 392 V 560 Z"/>
                <g class="traits-tunnel" clip-path="url(#clipPortail)">
                    <rect x="960" y="420" width="120" height="7" rx="3.5"/><rect x="990" y="452" width="150" height="7" rx="3.5"/><rect x="950" y="484" width="100" height="7" rx="3.5"/><rect x="1000" y="516" width="130" height="7" rx="3.5"/>
                </g>
            </g>
            <g class="g-train">
                <path class="faisceau" d="M 300 470 L 560 430 L 560 510 Z"/>
                <path class="train-corps" d="M 20 500 q 0 -34 34 -34 h 176 q 60 0 96 22 q 14 8 14 22 v 12 h -320 Z"/>
                <rect class="train-wagon" x="330" y="452" width="120" height="48" rx="10"/>
                <rect class="train-cabine" x="52" y="476" width="46" height="18" rx="6"/>
                <circle class="train-roue" cx="70" cy="512" r="12"/><circle class="train-roue" cx="150" cy="512" r="12"/><circle class="train-roue" cx="230" cy="512" r="12"/><circle class="train-roue" cx="370" cy="512" r="12"/>
                <circle class="train-nez" cx="296" cy="474" r="8"/>
                <rect class="train-bandeau" x="20" y="496" width="430" height="6"/>
            </g>
        </svg>
    <div class="scene-barre">
        <span class="scene-titre"><?= e(t('scene_titre')) ?></span>
        <label for="traversee-fermer" class="scene-passer" role="button" tabindex="0"><?= e(t('scene_passer')) ?></label>
        <a class="scene-suite" href="<?= e($pageCourante) ?>&amp;traversee=controle"><?= e(t('scene_continuer')) ?></a>
    </div>
</div>
