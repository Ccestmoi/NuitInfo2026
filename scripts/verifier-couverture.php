<?php

declare(strict_types=1);

// Garde-fou CI : le rapport de couverture versionné est-il à jour ? (logique dans src/couverture.php)
// Usage : php scripts/verifier-couverture.php <rapport-versionne.xml> <rapport-frais.xml>
require dirname(__DIR__) . '/src/couverture.php';
exit(couverture_verifier($argv[1] ?? '', $argv[2] ?? '', STDOUT));
