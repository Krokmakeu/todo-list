<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

// ----- Traitement -----
$utilisateur_id = utilisateur_connecte()['id'];
$liste_id       = lire_get_id('id');

$liste = ($liste_id === false)
    ? false
    : chercher_liste($pdo, $liste_id, $utilisateur_id);

if ($liste === false) {
    require __DIR__ . '/introuvable.php';
    exit;
}

$titre_page = $liste['nom'];
$taches     = lister_taches($pdo, $liste_id);

foreach ($taches as $indice => $tache) {
    $taches[$indice]['statut_libelle']   = libelle_statut($tache['statut']);
    $taches[$indice]['priorite_libelle'] = libelle_priorite($tache['priorite']);
    $taches[$indice]['echeance_libelle'] = ($tache['echeance'] === null)
        ? 'Sans échéance'
        : formater_date($tache['echeance']);
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($liste['nom']) ?></h1>
<p><a href="listes.php">← Retour à mes listes</a></p>
<p><a href="creer-tache.php?liste_id=<?= (int) $liste_id ?>" class="bouton">Nouvelle tâche</a></p>

<?php if (count($taches) === 0): ?>
    <p>Cette liste ne contient aucune tâche.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Tâche</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Échéance</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($taches as $tache): ?>
                <tr class="statut-<?= e($tache['statut']) ?>">
                    <td>
                        <span class="titre"><?= e($tache['titre']) ?></span>
                        <?php if ($tache['description'] !== null && $tache['description'] !== ''): ?>
                            <br><small><?= e($tache['description']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="priorite-<?= e($tache['priorite']) ?>"><?= e($tache['priorite_libelle']) ?></td>
                    <td><?= e($tache['statut_libelle']) ?></td>
                    <td><?= e($tache['echeance_libelle']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>