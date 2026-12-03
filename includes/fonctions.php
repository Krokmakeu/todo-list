<?php
declare(strict_types=1);

const STATUTS = [
    'a_faire'  => 'À faire',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
];

const PRIORITES = [
    'basse'   => 'Basse',
    'normale' => 'Normale',
    'haute'   => 'Haute',
];

const TRIS = [
    'creation' => 'Date de création',
    'titre'    => 'Titre',
    'echeance' => 'Échéance',
];

function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
function utilisateur_connecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function rediriger(string $adresse): void
{
    header('Location: ' . $adresse);
    exit;
}

function reserver_page(): void
{
    if (utilisateur_connecte() === null) {
        ajouter_message('erreur', 'Vous devez être connecté pour accéder à cette page.');
        rediriger('connexion.php');
    }
}

function ajouter_message(string $type, string $texte): void
{
    $_SESSION['messages'][] = ['type' => $type, 'texte' => $texte];
}

function recuperer_messages(): array
{
    $messages = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);

    return $messages;
}
function lire_post(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';

    return is_string($valeur) ? $valeur : '';
}
function libelle_statut(string $statut): string
{
    return STATUTS[$statut] ?? $statut;
}

function libelle_priorite(string $priorite): string
{
    return PRIORITES[$priorite] ?? $priorite;
}

function pourcentage_termine(int $total, int $terminees): int
{
    if ($total === 0) {
        return 0;
    }

    return (int) round($terminees / $total * 100);
}
function lire_get_id(string $nom): int|false
{
    $valeur = filter_input(INPUT_GET, $nom, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return is_int($valeur) ? $valeur : false;
}

function formater_date(string $date): string
{
    return (new DateTimeImmutable($date))->format('d/m/Y');
}
function lire_id(int $source, string $nom): int|false
{
    $valeur = filter_input($source, $nom, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return is_int($valeur) ? $valeur : false;
}
function lire_post_id(string $nom): int|false
{
    return lire_id(INPUT_POST, $nom);
}
function date_valide(string $date): bool
{
    $objet = DateTimeImmutable::createFromFormat('Y-m-d', $date);

    return $objet !== false && $objet->format('Y-m-d') === $date;
}
function lire_get(string $nom): string
{
    $valeur = $_GET[$nom] ?? '';

    return is_string($valeur) ? $valeur : '';
}

function filtrer_et_trier_taches(
    array $taches,
    string $statut,
    string $priorite,
    string $mot,
    string $tri
): array {
    $mot_minuscule = mb_strtolower($mot);

    $filtrees = array_filter(
        $taches,
        function (array $tache) use ($statut, $priorite, $mot_minuscule): bool {
            if ($statut !== '' && $tache['statut'] !== $statut) {
                return false;
            }
            if ($priorite !== '' && $tache['priorite'] !== $priorite) {
                return false;
            }
            if ($mot_minuscule !== ''
                && !str_contains(mb_strtolower($tache['titre']), $mot_minuscule)) {
                return false;
            }

            return true;
        }
    );

    $comparer = match ($tri) {
        'titre'    => fn (array $a, array $b): int
                          => mb_strtolower($a['titre']) <=> mb_strtolower($b['titre']),
        'echeance' => function (array $a, array $b): int {
            if ($a['echeance'] === $b['echeance']) {
                return 0;
            }
            if ($a['echeance'] === null) {
                return 1;
            }
            if ($b['echeance'] === null) {
                return -1;
            }

            return $a['echeance'] <=> $b['echeance'];
        },
        default    => fn (array $a, array $b): int
                          => [$a['date_creation'], $a['id']] <=> [$b['date_creation'], $b['id']],
    };

    usort($filtrees, $comparer);

    return $filtrees;
}