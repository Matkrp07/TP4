<?php

require_once __DIR__ . '/../app/Database/Database.php';

use App\Database\Database;

$pdo1 = Database::getConnection();
$pdo2 = Database::getConnection();

if ($pdo1 === $pdo2) {
    echo "Les deux appels utilisent la même connexion !";
} else {
    echo "Les connexions sont différentes.";
}
