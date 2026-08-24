<?php

// 1. Charger l'autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';

use App\Model\Repository\UtilisateurRepository;

// 2. Tester votre méthode
$user = UtilisateurRepository::findUserByEmail('test@example.com');
var_dump($user);