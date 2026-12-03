<?php

declare(strict_types=1);

/** @var string $profil @var array $casse */

$enfant = $profil === 'enfant';
$b = $casse['balle'];
$trajet = $casse['trajet'];
$anime = count($trajet) > 1;
// Durée d'une étape de la balle : le trajet complet est animé en CSS
$pas = 0.09;
$duree = $anime ? round((count($trajet) - 1) * $pas, 2) : 0;

// Position d'une case en % du terrain (coin haut-gauche, ou centre pour la balle)
$gauche = static fn (float $x): string => round($x / CASSE_LARGEUR * 100, 3) . '%';
$haut = static fn (float $y): string => round($y / CASSE_HAUTEUR * 100, 3) . '%';

// Rang de chaque salle dans le niveau (couleur de la rangée)
$anneesNiveau = array_column(casse_niveaux()[$casse['niveau'] - 1] ?? [], 'annee');
$rang = static fn (int $annee): int => (int) array_search($annee, $anneesNiveau, true);

$messages = [];
foreach ($casse['evenements'] as $evt) {
    // Type inconnu ignoré : un message manquant ne doit jamais casser la page
    $messages[] = match ($evt['type']) {
        'cassee' => '💥 ' . t('casse_efface') . ' ' . champ(salle($evt['annee']), 'titre') . ' (' . $evt['annee'] . ')',
        'restauree' => '💎 ' . t('casse_restaure'),
        'perdue' => '💨 ' . t('casse_perdue'),
        'niveau' => '🏁 ' . t('casse_niveau_fini'),
        'aimant' => '🧲 ' . t('casse_aimant'),
        default => null,
    };
}
$messages = array_values(array_unique(array_filter($messages)));

$direction = ($b['dx'] ?? 0) < 0 ? '↙' : '↘';
$statut = match ($casse['etat']) {
    'lancer' => t('casse_statut_lancer'),
    'decision' => t('casse_statut_decision') . ' ' . $direction,
    'niveau_fini' => t('casse_niveau_fini'),
    'gagne' => t('casse_gagne'),
    'perdu' => t('casse_perdu'),
    default => '',
};
$jouable = in_array($casse['etat'], ['lancer', 'decision'], true);
$autorisees = $jouable ? casse_positions_autorisees($casse) : [];
?>
<?php if ($anime): ?>
<style>
    @keyframes casse-trajet {
<?php foreach ($trajet as $i => [$x, $y]): ?>
        <?= round($i / (count($trajet) - 1) * 100, 3) ?>% { left: <?= $gauche($x + 0.5) ?>; top: <?= $haut($y + 0.5) ?>; }
<?php endforeach; ?>
    }
    .casse-balle { animation: casse-trajet <?= $duree ?>s linear backwards; }
    .casse-apres { animation-delay: <?= $duree ?>s; }
</style>
<?php endif; ?>

<section class="casse">
    <h1><?= e(t('casse_titre')) ?></h1>
    <p class="tagline"><?= e(t('casse_intro')) ?></p>

    <div class="casse-tableau" role="status">
        <span><?= e(t('casse_niveau')) ?> <strong><?= (int) $casse['niveau'] ?>/<?= count(casse_niveaux()) ?></strong></span>
        <span><?= e(t('quiz_score')) ?> <strong><?= (int) $casse['score'] ?></strong></span>
        <span><?= e(t('casse_vies')) ?> <strong aria-label="<?= (int) $casse['vies'] ?>"><?= str_repeat('❤️', max(0, (int) $casse['vies'])) ?></strong></span>
        <span><?= e(t('casse_briques')) ?> <strong><?= count($casse['briques']) ?></strong></span>
    </div>

    <div class="casse-jeu">
        <div class="casse-terrain" aria-hidden="true">
            <?php foreach ($casse['briques'] as $cle => $brique): ?>
                <?php [$y, $x] = array_map('intval', explode(':', $cle)); ?>
                <span class="casse-brique rang-<?= $rang($brique['annee']) ?><?= $brique['special'] ? ' speciale' : '' ?>"
                      style="left: <?= $gauche($x) ?>; top: <?= $haut($y) ?>;"><?= e($brique['special'] ? '💎' : salle($brique['annee'])['icone']) ?></span>
            <?php endforeach; ?>

            <?php if ($anime): ?>
                <?php foreach ($casse['evenements'] as $evt): ?>
                    <?php if (in_array($evt['type'], ['cassee', 'restauree'], true)): ?>
                        <span class="casse-brique brisee rang-<?= $rang($evt['annee']) ?><?= $evt['type'] === 'restauree' ? ' speciale' : '' ?>"
                              style="left: <?= $gauche($evt['x']) ?>; top: <?= $haut($evt['y']) ?>; animation-delay: <?= round($evt['etape'] * $pas, 2) ?>s;"><?= e($evt['type'] === 'restauree' ? '💎' : salle($evt['annee'])['icone']) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ($enfant && $casse['etat'] === 'decision'): ?>
                <span class="casse-chute casse-apres" style="left: <?= $gauche(casse_point_chute($casse)) ?>; top: <?= $haut(casse_ligne_balle()) ?>;"></span>
            <?php endif; ?>

            <span class="casse-raquette" style="left: <?= $gauche($casse['raquette']) ?>; top: <?= $haut(CASSE_HAUTEUR - 1) ?>; width: <?= $gauche($casse['largeur']) ?>;"></span>

            <?php if ($casse['etat'] !== 'perdu' || $anime): ?>
                <!-- Partie perdue : la balle finit sous le terrain (masquée) après sa chute -->
                <span class="casse-balle" style="left: <?= $gauche($b['x'] + 0.5) ?>; top: <?= $haut($casse['etat'] === 'perdu' ? CASSE_HAUTEUR + 1 : $b['y'] + 0.5) ?>;"></span>
            <?php endif; ?>
        </div>

        <?php if ($jouable): ?>
            <!-- Une case par colonne : cliquer centre la raquette sur cette colonne -->
            <nav class="casse-colonnes" aria-label="<?= e(t('casse_choisir_colonne')) ?>">
                <?php for ($c = 0; $c < CASSE_LARGEUR; $c++): ?>
                    <?php if (in_array(casse_position_centree($c, $casse['largeur']), $autorisees, true)): ?>
                        <a class="casse-colonne" href="?page=casse&amp;action=placer&amp;col=<?= $c ?>"
                           aria-label="<?= e(t('casse_colonne')) ?> <?= $c + 1 ?>"><?= $c + 1 ?></a>
                    <?php else: ?>
                        <span class="casse-colonne interdite" aria-hidden="true"><?= $c + 1 ?></span>
                    <?php endif; ?>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </div>

    <p class="casse-statut"><?= e($statut) ?></p>

    <div class="casse-actions">
        <?php if ($casse['etat'] === 'lancer'): ?>
            <a class="btn" href="?page=casse&amp;action=lancer&amp;dir=-1">↖ <?= e(t('casse_lancer_gauche')) ?></a>
            <a class="btn" href="?page=casse&amp;action=lancer&amp;dir=1"><?= e(t('casse_lancer_droite')) ?> ↗</a>
        <?php elseif ($casse['etat'] === 'niveau_fini'): ?>
            <a class="btn" href="?page=casse&amp;action=suivant"><?= e(t('casse_suivant')) ?> →</a>
        <?php endif; ?>
        <a class="btn btn-secondaire" href="?page=casse&amp;action=recommencer"><?= e(t('casse_recommencer')) ?></a>
    </div>

    <?php if ($messages !== []): ?>
        <ul class="casse-messages casse-apres">
            <?php foreach (array_slice($messages, 0, 4) as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
            <?php if (count($messages) > 4): ?>
                <li>… +<?= count($messages) - 4 ?></li>
            <?php endif; ?>
        </ul>
    <?php endif; ?>

    <details class="casse-regles">
        <summary><?= e(t('casse_regles_titre')) ?></summary>
        <ul>
            <li><?= e(t('casse_regle_1')) ?></li>
            <li><?= e(t('casse_regle_2')) ?></li>
            <li><?= e(t('casse_regle_3')) ?></li>
            <li><?= e(t('casse_regle_4')) ?></li>
        </ul>
    </details>
</section>
