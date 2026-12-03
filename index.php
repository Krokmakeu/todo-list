<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';

// ----- Traitement -----
$titre_page  = 'Accueil';
$utilisateur = utilisateur_connecte();

if ($utilisateur !== null) {
    $utilisateur_id = $utilisateur['id'];
    $nb_listes      = compter_listes($pdo, $utilisateur_id);
    $nb_par_statut  = compter_taches_par_statut($pdo, $utilisateur_id);
    $prochaines     = lister_prochaines_taches($pdo, $utilisateur_id);

    foreach ($prochaines as $indice => $tache) {
        $prochaines[$indice]['priorite_libelle'] = libelle_priorite($tache['priorite']);
        $prochaines[$indice]['statut_libelle']   = libelle_statut($tache['statut']);
        $prochaines[$indice]['echeance_libelle'] = formater_date($tache['echeance']);
    }
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<?php if ($utilisateur === null): ?>

    <h1>Bienvenue</h1>
    <p>ToDo List vous permet d'organiser vos tâches en listes, de suivre leur avancement et de ne rien oublier.</p>
    <p>
        <a href="connexion.php" class="bouton">Se connecter</a>
        <a href="inscription.php">Créer un compte</a>
    </p>

<?php else: ?>

    <h1>Tableau de bord</h1>
    <p>Bonjour <?= e($utilisateur['identifiant']) ?>.</p>

    <div class="cartes">
        <div class="carte">
            <span class="chiffre"><?= $nb_listes ?></span>
            liste(s)
        </div>
        <?php foreach (STATUTS as $code => $libelle): ?>
            <div class="carte">
                <span class="chiffre"><?= $nb_par_statut[$code] ?></span>
                <?= e($libelle) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Mes 5 prochaines tâches</h2>

    <?php if (count($prochaines) === 0): ?>
        <p>Aucune tâche à venir.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Tâche</th>
                    <th>Liste</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Échéance</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prochaines as $tache): ?>
                    <tr>
                        <td><?= e($tache['titre']) ?></td>
                        <td>
                            <a href="liste.php?id=<?= (int) $tache['liste_id'] ?>"><?= e($tache['liste_nom']) ?></a>
                        </td>
                        <td class="priorite-<?= e($tache['priorite']) ?>"><?= e($tache['priorite_libelle']) ?></td>
                        <td><?= e($tache['statut_libelle']) ?></td>
                        <td><?= e($tache['echeance_libelle']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p><a href="listes.php">Voir toutes mes listes</a></p>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>