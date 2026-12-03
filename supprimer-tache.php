<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$utilisateur_id = utilisateur_connecte()['id'];
$tache_id       = lire_post_id('tache_id');

$tache = ($tache_id === false)
    ? false
    : chercher_tache($pdo, $tache_id, $utilisateur_id);

if ($tache === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

supprimer_tache($pdo, $tache_id, $utilisateur_id);
ajouter_message('succes', 'La tâche « ' . $tache['titre'] . ' » a été supprimée.');
rediriger('liste.php?id=' . $tache['liste_id']);