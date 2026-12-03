<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/demarrage.php';

http_response_code(404);
$titre_page = 'Page introuvable';

require __DIR__ . '/includes/header.php';
?>
<h1>Page introuvable</h1>
<p>La page demandée n'existe pas ou n'est pas accessible.</p>
<p><a href="index.php">Retour à l'accueil</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>