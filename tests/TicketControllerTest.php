
<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$user = new Client(1, 'Martin', 'Sophie', 'sophie@example.fr');

// 1 et 2. Afficher la liste et vérifier les tickets
$ticket = $controller->store(
    'Ordinateur en panne',
    'Le poste ne démarre plus.',
    $user
);

$tickets = $controller->index();

assert(count($tickets) === 1);
echo "Tests 1 et 2 : liste des tickets OK." . PHP_EOL;

// 3. Consulter un ticket existant
$detail = $controller->show($ticket->getId());

assert($detail === $ticket);
echo "Test 3 : détail du ticket OK." . PHP_EOL;

// 4. Consulter un ticket inexistant
try {
    $controller->show(999);
    assert(false);
} catch (RuntimeException $e) {
    echo "Test 4 : ticket inexistant signalé." . PHP_EOL;
}

// 5. Créer un ticket depuis le contrôleur
$secondTicket = $controller->store(
    'Problème de messagerie',
    'Impossible de recevoir les emails.',
    $user
);

assert(count($controller->index()) === 2);
echo "Test 5 : création depuis le contrôleur OK." . PHP_EOL;

// 6. Fermer un ticket depuis le contrôleur
$controller->close($ticket->getId());

assert($ticket->getStatus() === 'ferme');
echo "Test 6 : fermeture depuis le contrôleur OK." . PHP_EOL;

// 7. Vérifier que les règles métier restent appliquées
try {
    $controller->close($ticket->getId());
    assert(false);
} catch (RuntimeException $e) {
    echo "Test 7 : seconde fermeture refusée." . PHP_EOL;
}

echo PHP_EOL . "Tous les tests du contrôleur sont terminés !" . PHP_EOL;
 