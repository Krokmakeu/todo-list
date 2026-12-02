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