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

// Choix de l'utilisateur, ramenés à des valeurs autorisées
$statut   = lire_get('statut');
$priorite = lire_get('priorite');
$mot      = trim(lire_get('q'));
$tri      = lire_get('tri');

if (!isset(STATUTS[$statut])) {
    $statut = '';
}
if (!isset(PRIORITES[$priorite])) {
    $priorite = '';
}
if (!isset(TRIS[$tri])) {
    $tri = 'creation';
}

$toutes_les_taches = lister_taches($pdo, $liste_id);
$taches = filtrer_et_trier_taches($toutes_les_taches, $statut, $priorite, $mot, $tri);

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

<?php if (count($toutes_les_taches) > 0): ?>
    <form method="get" action="liste.php" class="filtres">
        <input type="hidden" name="id" value="<?= (int) $liste_id ?>">

        <label>Recherche
            <input type="search" name="q" value="<?= e($mot) ?>">
        </label>

        <label>Statut
            <select name="statut">
                <option value=""<?= $statut === '' ? ' selected' : '' ?>>Tous</option>
                <?php foreach (STATUTS as $code => $libelle): ?>
                    <option value="<?= e($code) ?>"<?= $code === $statut ? ' selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Priorité
            <select name="priorite">
                <option value=""<?= $priorite === '' ? ' selected' : '' ?>>Toutes</option>
                <?php foreach (PRIORITES as $code => $libelle): ?>
                    <option value="<?= e($code) ?>"<?= $code === $priorite ? ' selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Trier par
            <select name="tri">
                <?php foreach (TRIS as $code => $libelle): ?>
                    <option value="<?= e($code) ?>"<?= $code === $tri ? ' selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <button type="submit">Filtrer</button>
        <a href="liste.php?id=<?= (int) $liste_id ?>">Réinitialiser</a>
    </form>
<?php endif; ?>

<?php if (count($toutes_les_taches) === 0): ?>
    <p>Cette liste ne contient aucune tâche.</p>
<?php elseif (count($taches) === 0): ?>
    <p>Aucune tâche ne correspond à votre recherche.</p>
<?php else: ?>
    <p><small><?= count($taches) ?> tâche(s) affichée(s) sur <?= count($toutes_les_taches) ?></small></p>
    <table>
        <thead>
            <tr>
                <th>Tâche</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Échéance</th>
                <th>Actions</th>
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
                    <td>
                        <form method="post" action="changer-statut-tache.php" class="en-ligne">
                            <input type="hidden" name="tache_id" value="<?= (int) $tache['id'] ?>">
                            <select name="statut" aria-label="Nouveau statut">
                                <?php foreach (STATUTS as $code => $libelle): ?>
                                    <option value="<?= e($code) ?>"<?= $code === $tache['statut'] ? ' selected' : '' ?>><?= e($libelle) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit">Changer</button>
                        </form>
                        <form method="post" action="supprimer-tache.php" class="en-ligne"
                              onsubmit="return confirm('Supprimer cette tâche ?');">
                            <input type="hidden" name="tache_id" value="<?= (int) $tache['id'] ?>">
                            <button type="submit" class="danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>