<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Garde-fous d'accessibilité (zéro JavaScript) : un <label> n'est jamais un
 * bouton au clavier — Entrée/Espace n'y font rien sans script. Les contrôles
 * clavier doivent être de vrais liens, boutons ou champs de formulaire.
 */
final class AccessibiliteTest extends TestCase
{
    public function testAucunLabelNeJoueLeRoleDUnBouton(): void
    {
        foreach (glob(dirname(__DIR__) . '/templates/*.php') as $fichier) {
            preg_match_all('#<label\b[^>]*>#i', (string) file_get_contents($fichier), $labels);
            foreach ($labels[0] as $label) {
                $this->assertStringNotContainsString('role="button"', $label, basename($fichier) . ' : ' . $label);
                $this->assertStringNotContainsString('tabindex', $label, basename($fichier) . ' : ' . $label);
            }
        }
    }
}
