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
function ajouter_liste(PDO $pdo, string $nom, int $utilisateur_id): int
{
    $requete = $pdo->prepare(
        'INSERT INTO liste (nom, utilisateur_id) VALUES (:nom, :utilisateur_id)'
    );
    $requete->execute([
        ':nom'            => $nom,
        ':utilisateur_id' => $utilisateur_id,
    ]);

    return (int) $pdo->lastInsertId();
}
function renommer_liste(PDO $pdo, int $liste_id, string $nom, int $utilisateur_id): void
{
    $requete = $pdo->prepare(
        'UPDATE liste SET nom = :nom
         WHERE id = :id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        ':nom'            => $nom,
        ':id'             => $liste_id,
        ':utilisateur_id' => $utilisateur_id,
    ]);
}

function supprimer_liste(PDO $pdo, int $liste_id, int $utilisateur_id): void
{
    $requete = $pdo->prepare(
        'DELETE FROM liste WHERE id = :id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        ':id'             => $liste_id,
        ':utilisateur_id' => $utilisateur_id,
    ]);
}
function ajouter_tache(
    PDO $pdo,
    int $liste_id,
    string $titre,
    ?string $description,
    string $priorite,
    string $statut,
    ?string $echeance
): int {
    $requete = $pdo->prepare(
        'INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance)
         VALUES (:liste_id, :titre, :description, :priorite, :statut, :echeance)'
    );
    $requete->execute([
        ':liste_id'    => $liste_id,
        ':titre'       => $titre,
        ':description' => $description,
        ':priorite'    => $priorite,
        ':statut'      => $statut,
        ':echeance'    => $echeance,
    ]);

    return (int) $pdo->lastInsertId();
}
function lister_taches(PDO $pdo, int $liste_id): array
{
    $requete = $pdo->prepare(
        'SELECT id, titre, description, priorite, statut, echeance, date_creation
         FROM tache
         WHERE liste_id = :liste_id
         ORDER BY date_creation, id'
    );
    $requete->execute([':liste_id' => $liste_id]);

    return $requete->fetchAll();
}
function compter_listes(PDO $pdo, int $utilisateur_id): int
{
    $requete = $pdo->prepare(
        'SELECT COUNT(*) FROM liste WHERE utilisateur_id = :utilisateur_id'
    );
    $requete->execute([':utilisateur_id' => $utilisateur_id]);

    return (int) $requete->fetchColumn();
}

function compter_taches_par_statut(PDO $pdo, int $utilisateur_id): array
{
    $requete = $pdo->prepare(
        'SELECT t.statut, COUNT(*) AS nb
         FROM tache t
         INNER JOIN liste l ON l.id = t.liste_id
         WHERE l.utilisateur_id = :utilisateur_id
         GROUP BY t.statut'
    );
    $requete->execute([':utilisateur_id' => $utilisateur_id]);

    $comptes = array_fill_keys(array_keys(STATUTS), 0);
    foreach ($requete->fetchAll() as $ligne) {
        $comptes[$ligne['statut']] = (int) $ligne['nb'];
    }

    return $comptes;
}

function lister_prochaines_taches(PDO $pdo, int $utilisateur_id): array
{
    $requete = $pdo->prepare(
        "SELECT t.id, t.titre, t.priorite, t.statut, t.echeance,
                t.liste_id, l.nom AS liste_nom
         FROM tache t
         INNER JOIN liste l ON l.id = t.liste_id
         WHERE l.utilisateur_id = :utilisateur_id
           AND t.statut <> 'terminee'
           AND t.echeance IS NOT NULL
         ORDER BY t.echeance ASC, t.id ASC
         LIMIT 5"
    );
    $requete->execute([':utilisateur_id' => $utilisateur_id]);

    return $requete->fetchAll();
}