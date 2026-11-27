<?php
declare(strict_types=1);

$hote         = 'localhost';
$base         = 'todo_list';
$utilisateur  = 'root';
$mot_de_passe = '';   // WampServer : root sans mot de passe par défaut

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Connexion à la base impossible : ' . $e->getMessage());
    http_response_code(500);
    exit('Le service est momentanément indisponible. Veuillez réessayer plus tard.');
}