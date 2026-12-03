<?php
declare(strict_types=1);

function chercher_utilisateur_par_identifiant(PDO $pdo, string $identifiant): array|false
{
    $requete = $pdo->prepare(
        'SELECT id, identifiant, mdp_hash FROM utilisateur WHERE identifiant = :identifiant'
    );
    $requete->execute([':identifiant' => $identifiant]);

    return $requete->fetch();
}

function ajouter_utilisateur(PDO $pdo, string $identifiant, string $mdp_hash): int
{
    $requete = $pdo->prepare(
        'INSERT INTO utilisateur (identifiant, mdp_hash) VALUES (:identifiant, :mdp_hash)'
    );
    $requete->execute([
        ':identifiant' => $identifiant,
        ':mdp_hash'    => $mdp_hash,
    ]);

    return (int) $pdo->lastInsertId();
}

function lister_listes(PDO $pdo, int $utilisateur_id): array
{
    $requete = $pdo->prepare(
        "SELECT l.id, l.nom,
                COUNT(t.id) AS nb_taches,
                COUNT(CASE WHEN t.statut = 'terminee' THEN 1 END) AS nb_terminees
         FROM liste l
         LEFT JOIN tache t ON t.liste_id = l.id
         WHERE l.utilisateur_id = :utilisateur_id
         GROUP BY l.id, l.nom
         ORDER BY l.nom"
    );
    $requete->execute([':utilisateur_id' => $utilisateur_id]);

    return $requete->fetchAll();
}

function chercher_liste(PDO $pdo, int $liste_id, int $utilisateur_id): array|false
{
    $requete = $pdo->prepare(
        'SELECT id, nom FROM liste
         WHERE id = :id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        ':id'             => $liste_id,
        ':utilisateur_id' => $utilisateur_id,
    ]);

    return $requete->fetch();
}

function lister_taches(PDO $pdo, int $liste_id): array
{
    $requete = $pdo->prepare(
        'SELECT id, titre, description, priorite, statut, echeance
         FROM tache
         WHERE liste_id = :liste_id
         ORDER BY date_creation, id'
    );
    $requete->execute([':liste_id' => $liste_id]);

    return $requete->fetchAll();
}