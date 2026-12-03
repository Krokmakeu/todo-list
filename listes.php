<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';
reserver_page();

// ----- Traitement -----
$titre_page     = 'Mes listes';
$utilisateur_id = utilisateur_connecte()['id'];

$listes = lister_listes($pdo, $utilisateur_id);

foreach ($listes as $indice => $liste) {
    $listes[$indice]['pourcentage'] = pourcentage_termine(
        (int) $liste['nb_taches'],
        (int) $liste['nb_terminees']
    );
}

// ----- Affichage -----
require __DIR__ . '/includes/header.php';
?>
<h1>Mes listes</h1>

<p><a href="creer-liste.php" class="bouton">Nouvelle liste</a></p>   <!-- ← brique 1 -->

<?php if (count($listes) === 0): ?>
    <p>Vous n'avez encore aucune liste.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Liste</th>
                <th>Tâches</th>
                <th>Avancement</th>
                <th>Actions</th>                                      <!-- ← AJOUT n°1 -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listes as $liste): ?>
                <tr>
                    <td>
                        <a href="liste.php?id=<?= (int) $liste['id'] ?>"><?= e($liste['nom']) ?></a>
                    </td>
                    <td><?= (int) $liste['nb_taches'] ?></td>
                    <td>
                        <progress max="100" value="<?= $liste['pourcentage'] ?>"></progress>
                        <?= $liste['pourcentage'] ?> %
                    </td>
                    <td>                                              <!-- ← AJOUT n°2 : toute la cellule -->
                        <a href="renommer-liste.php?id=<?= (int) $liste['id'] ?>">Renommer</a>
                        <form method="post" action="supprimer-liste.php" class="en-ligne"
                              onsubmit="return confirm('Supprimer cette liste et toutes ses tâches ?');">
                            <input type="hidden" name="liste_id" value="<?= (int) $liste['id'] ?>">
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>