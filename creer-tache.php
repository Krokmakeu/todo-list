<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

// ----- Traitement -----
$est_post       = ($_SERVER['REQUEST_METHOD'] === 'POST');
$utilisateur_id = utilisateur_connecte()['id'];
$liste_id       = $est_post ? lire_post_id('liste_id') : lire_get_id('liste_id');

$liste = ($liste_id === false)
    ? false
    : chercher_liste($pdo, $liste_id, $utilisateur_id);

if ($liste === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

$titre_page  = 'Nouvelle tâche';
$erreurs     = [];
$titre       = '';
$description = '';
$echeance    = '';
$priorite    = 'normale';
$statut      = 'a_faire';

if ($est_post) {
    $titre       = trim(lire_post('titre'));
    $description = trim(lire_post('description'));
    $echeance    = trim(lire_post('echeance'));
    $priorite    = lire_post('priorite');
    $statut      = lire_post('statut');

    if ($titre === '') {
        $erreurs[] = 'Le titre est obligatoire.';
    } elseif (mb_strlen($titre) > 150) {
        $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
    }

    if (mb_strlen($description) > 1000) {
        $erreurs[] = 'La description ne doit pas dépasser 1000 caractères.';
    }

    if ($echeance !== '' && !date_valide($echeance)) {
        $erreurs[] = "L'échéance n'est pas une date valide.";
    }

    if (!isset(PRIORITES[$priorite])) {
        $erreurs[] = "La priorité choisie n'est pas valide.";
    }

    if (!isset(STATUTS[$statut])) {
        $erreurs[] = "Le statut choisi n'est pas valide.";
    }

    if (count($erreurs) === 0) {
        ajouter_tache(
            $pdo,
            $liste_id,
            $titre,
            $description === '' ? null : $description,
            $priorite,
            $statut,
            $echeance === '' ? null : $echeance
        );
        ajouter_message('succes', 'La tâche « ' . $titre . ' » a été ajoutée.');
        rediriger('liste.php?id=' . $liste_id);
    }
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Nouvelle tâche</h1>
<p>Liste : <strong><?= e($liste['nom']) ?></strong></p>

<?php if (count($erreurs) > 0): ?>
    <div class="message erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="creer-tache.php">
    <input type="hidden" name="liste_id" value="<?= (int) $liste_id ?>">

    <p>
        <label for="titre">Titre</label><br>
        <input type="text" id="titre" name="titre" maxlength="150"
               value="<?= e($titre) ?>" required>
    </p>
    <p>
        <label for="description">Description (facultative)</label><br>
        <textarea id="description" name="description" maxlength="1000"><?= e($description) ?></textarea>
    </p>
    <p>
        <label for="echeance">Échéance (facultative)</label><br>
        <input type="date" id="echeance" name="echeance" value="<?= e($echeance) ?>">
    </p>
    <p>
        <label for="priorite">Priorité</label><br>
        <select id="priorite" name="priorite">
            <?php foreach (PRIORITES as $code => $libelle): ?>
                <option value="<?= e($code) ?>"<?= $code === $priorite ? ' selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="statut">Statut</label><br>
        <select id="statut" name="statut">
            <?php foreach (STATUTS as $code => $libelle): ?>
                <option value="<?= e($code) ?>"<?= $code === $statut ? ' selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <button type="submit">Ajouter la tâche</button>
        <a href="liste.php?id=<?= (int) $liste_id ?>">Annuler</a>
    </p>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>