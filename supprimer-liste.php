<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$utilisateur_id = utilisateur_connecte()['id'];
$liste_id       = lire_post_id('liste_id');

$liste = ($liste_id === false)
    ? false
    : chercher_liste($pdo, $liste_id, $utilisateur_id);

if ($liste === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

supprimer_liste($pdo, $liste_id, $utilisateur_id);
ajouter_message('succes', 'La liste « ' . $liste['nom'] . ' » a été supprimée.');
rediriger('listes.php');