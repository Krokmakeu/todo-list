<?php
declare(strict_types=1);
// Variable attendue : $titre_page, définie par la page avant l'inclusion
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
        </ul>
    </nav>
</header>
<main>