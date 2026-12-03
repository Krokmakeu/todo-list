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

<?php if (count($listes) === 0): ?>
    <p>Vous n'avez encore aucune liste.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Liste</th>
                <th>Tâches</th>
                <th>Avancement</th>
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
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>