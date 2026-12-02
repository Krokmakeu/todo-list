<?php
declare(strict_types=1);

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