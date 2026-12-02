<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';

// ----- Traitement -----
$titre_page  = 'Inscription';
$erreurs     = [];
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant  = trim(lire_post('identifiant'));
    $mot_de_passe = lire_post('mot_de_passe');

    if ($identifiant === '') {
        $erreurs[] = "L'identifiant est obligatoire.";
    } elseif (mb_strlen($identifiant) > 50) {
        $erreurs[] = "L'identifiant ne doit pas dépasser 50 caractères.";
    } elseif (chercher_utilisateur_par_identifiant($pdo, $identifiant) !== false) {
        $erreurs[] = "Cet identifiant est déjà utilisé.";
    }

    if (strlen($mot_de_passe) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (count($erreurs) === 0) {
        $mdp_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        ajouter_utilisateur($pdo, $identifiant, $mdp_hash);
        ajouter_message('succes', 'Votre compte a été créé. Vous pouvez maintenant vous connecter.');
        rediriger('connexion.php');
    }
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Inscription</h1>

<?php if (count($erreurs) > 0): ?>
    <div class="message erreur">
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="inscription.php">
    <p>
        <label for="identifiant">Identifiant</label><br>
        <input type="text" id="identifiant" name="identifiant" maxlength="50"
               value="<?= e($identifiant) ?>" required>
    </p>
    <p>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </p>
    <p><button type="submit">Créer mon compte</button></p>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>