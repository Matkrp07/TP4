
<?php

require_once __DIR__ . '/../app/Database/Database.php';

use App\Database\Database;

putenv('DB_PASSWORD=mot_de_passe_incorrect');

try {
    $pdo = Database::getConnection();

    echo "Connexion réussie.";
} catch (RuntimeException $exception) {
    echo "Test réussi : " . $exception->getMessage();
}
