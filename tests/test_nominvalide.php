
<?php

require_once __DIR__ . '/../app/Database/Database.php';

use App\Database\Database;

putenv('DB_NAME=base_inexistante');

try {
    $pdo = Database::getConnection();

    echo "Connexion réussie.";
} catch (RuntimeException $exception) {
    echo "Test réussi : " . $exception->getMessage();
}
