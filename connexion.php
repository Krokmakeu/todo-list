<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';

// Un utilisateur déjà connecté n'a rien à faire ici
if (utilisateur_connecte() !== null) {
    rediriger('index.php');
}

// ----- Traitement -----
$titre_page  = 'Connexion';
$erreur      = '';
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant  = trim(lire_post('identifiant'));
    $mot_de_passe = lire_post('mot_de_passe');

    $utilisateur = chercher_utilisateur_par_identifiant($pdo, $identifiant);

    if ($utilisateur !== false && password_verify($mot_de_passe, $utilisateur['mdp_hash'])) {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id'          => (int) $utilisateur['id'],
            'identifiant' => $utilisateur['identifiant'],
        ];
        ajouter_message('succes', 'Vous êtes connecté.');
        rediriger('index.php');
    }

    $erreur = 'Identifiant ou mot de passe incorrect.';
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Connexion</h1>

<?php if ($erreur !== ''): ?>
    <div class="message erreur"><?= e($erreur) ?></div>
<?php endif; ?>

<form method="post" action="connexion.php">
    <p>
        <label for="identifiant">Identifiant</label><br>
        <input type="text" id="identifiant" name="identifiant" maxlength="50"
               value="<?= e($identifiant) ?>" required>
    </p>
    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </p>
    <p><button type="submit">Se connecter</button></p>
</form>

<p>Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>