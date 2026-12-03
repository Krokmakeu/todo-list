<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('listes.php');
}

$utilisateur_id = utilisateur_connecte()['id'];
$tache_id       = lire_post_id('tache_id');
$statut         = lire_post('statut');

$tache = ($tache_id === false)
    ? false
    : chercher_tache($pdo, $tache_id, $utilisateur_id);

if ($tache === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

if (!isset(STATUTS[$statut])) {
    ajouter_message('erreur', "Le statut choisi n'est pas valide.");
    rediriger('liste.php?id=' . $tache['liste_id']);
}

changer_statut_tache($pdo, $tache_id, $statut, $utilisateur_id);
ajouter_message(
    'succes',
    'La tâche « ' . $tache['titre'] . ' » est maintenant « ' . libelle_statut($statut) . ' ».'
);
rediriger('liste.php?id=' . $tache['liste_id']);