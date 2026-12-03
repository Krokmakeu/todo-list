<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

// ----- Traitement -----
$est_post       = ($_SERVER['REQUEST_METHOD'] === 'POST');
$utilisateur_id = utilisateur_connecte()['id'];
$liste_id       = $est_post ? lire_post_id('liste_id') : lire_get_id('id');

$liste = ($liste_id === false)
    ? false
    : chercher_liste($pdo, $liste_id, $utilisateur_id);

if ($liste === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

$titre_page = 'Renommer la liste';
$erreurs    = [];
$nom        = $liste['nom'];

if ($est_post) {
    $nom = trim(lire_post('nom'));

    if ($nom === '') {
        $erreurs[] = 'Le nom de la liste est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $erreurs[] = 'Le nom de la liste ne doit pas dépasser 100 caractères.';
    }

    if (count($erreurs) === 0) {
        renommer_liste($pdo, $liste_id, $nom, $utilisateur_id);
        ajouter_message('succes', 'La liste a été renommée en « ' . $nom . ' ».');
        rediriger('listes.php');
    }
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Renommer la liste</h1>

<?php if (count($erreurs) > 0): ?>
    <div class="message erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="renommer-liste.php">
    <input type="hidden" name="liste_id" value="<?= (int) $liste_id ?>">
    <p>
        <label for="nom">Nom de la liste</label><br>
        <input type="text" id="nom" name="nom" maxlength="100"
               value="<?= e($nom) ?>" required>
    </p>
    <p>
        <button type="submit">Enregistrer</button>
        <a href="listes.php">Annuler</a>
    </p>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>