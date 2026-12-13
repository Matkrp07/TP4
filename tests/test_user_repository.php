
<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/UserRepository.php';

use App\Repositories\UserRepository;

$repository = new UserRepository();

// Rechercher l'utilisateur créé précédemment
$user = $repository->findByEmail('jean.test@helpdesk.local');

if ($user !== null) {
    echo "Utilisateur trouvé !\n";
    echo "Nom : " . $user['firstname'] . " " . $user['lastname'] . "\n";
    echo "Email : " . $user['email'] . "\n";
} else {
    echo "Utilisateur introuvable.\n";
}

// Tester un email inexistant
$unknown = $repository->findByEmail('inexistant@example.com');

if ($unknown === null) {
    echo "Email inexistant correctement détecté.\n";
}
