
<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/UserRepository.php';
require_once __DIR__ . '/../app/Services/AuthService.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$repository = new UserRepository();
$authService = new AuthService($repository);

// TEST 1 : bons identifiants
echo "\nTEST 1 - Identifiants corrects\n";

$user = $authService->authenticate(
    'jean.test@helpdesk.local',
    'MotDePasseTest123!'
);

echo $user !== null
    ? "Connexion acceptée.\n"
    : "Échec de connexion.\n";

// TEST 2 : mauvais email
echo "\nTEST 2 - Email inconnu\n";

$user = $authService->authenticate(
    'inconnu@example.com',
    'MotDePasseTest123!'
);

echo $user === null
    ? "Connexion refusée.\n"
    : "Erreur : connexion acceptée.\n";

// TEST 3 : mauvais mot de passe
echo "\nTEST 3 - Mauvais mot de passe\n";

$user = $authService->authenticate(
    'jean.test@helpdesk.local',
    'mauvaismotdepasse'
);

echo $user === null
    ? "Connexion refusée.\n"
    : "Erreur : connexion acceptée.\n";
