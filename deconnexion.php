<?php
declare(strict_types=1);
require __DIR__ . '/includes/demarrage.php';

$_SESSION = [];
session_regenerate_id(true);
ajouter_message('succes', 'Vous êtes déconnecté.');
rediriger('index.php');