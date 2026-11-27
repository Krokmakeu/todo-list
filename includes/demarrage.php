<?php
declare(strict_types=1);

// 1. Les erreurs PHP ne s'affichent jamais, elles vont dans le journal
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// 2. La session est disponible dans toutes les pages
session_start();

// 3. Les fonctions, puis la connexion à la base
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/requetes.php';
require_once __DIR__ . '/connexion-bdd.php';