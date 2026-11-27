<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';

// ----- Traitement -----
$titre_page = 'Accueil';

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Bienvenue</h1>
<p>Application de gestion de listes de tâches.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>