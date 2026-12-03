<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

// ----- Traitement -----
$titre_page = 'Nouvelle liste';
$erreurs    = [];
$nom        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(lire_post('nom'));

    if ($nom === '') {
        $erreurs[] = 'Le nom de la liste est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $erreurs[] = 'Le nom de la liste ne doit pas dépasser 100 caractères.';
    }

    if (count($erreurs) === 0) {
        ajouter_liste($pdo, $nom, utilisateur_connecte()['id']);
        ajouter_message('succes', 'La liste « ' . $nom . ' » a été créée.');
        rediriger('listes.php');
    }
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Nouvelle liste</h1>

<?php if (count($erreurs) > 0): ?>
    <div class="message erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="creer-liste.php">
    <p>
        <label for="nom">Nom de la liste</label><br>
        <input type="text" id="nom" name="nom" maxlength="100"
               value="<?= e($nom) ?>" required>
    </p>
    <p>
        <button type="submit">Créer la liste</button>
        <a href="listes.php">Annuler</a>
    </p>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>