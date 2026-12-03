<?php
declare(strict_types=1);
// Variable attendue : $titre_page, définie par la page avant l'inclusion
$connecte = utilisateur_connecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre_page) ?> – ToDo List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">ToDo List</a>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <?php if ($connecte !== null): ?>
                <li><a href="listes.php">Mes listes</a></li>
                <li class="utilisateur">Connecté : <?= e($connecte['identifiant']) ?></li>
                <li><a href="deconnexion.php">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="connexion.php">Connexion</a></li>
                <li><a href="inscription.php">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main>
<?php foreach (recuperer_messages() as $message): ?>
    <div class="message <?= e($message['type']) ?>"><?= e($message['texte']) ?></div>
<?php endforeach; ?>