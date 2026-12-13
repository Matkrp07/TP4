
<?php

require_once __DIR__ . '/../src/Entities/User.php';
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';

use App\Entities\Client;
use App\Services\TicketService;
use App\Repositories\InMemoryTicketRepository;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);

$user = new Client(1, 'Martin', 'Sophie', 'sophie@example.fr');

// 1. Créer un ticket valide
$ticket = $service->createTicket(
    'Ordinateur en panne',
    'Le poste ne démarre plus.',
    $user
);

// 2. Vérifier son enregistrement
assert($service->getTicket($ticket->getId()) === $ticket);
echo "Tests 1 et 2 : création et enregistrement OK." . PHP_EOL;

// 3. Refuser un titre vide
try {
    $service->createTicket('', 'Description valide', $user);
    assert(false);
} catch (InvalidArgumentException $e) {
    echo "Test 3 : titre vide refusé." . PHP_EOL;
}

// 4. Vérifier le refus de création
assert(count($service->getAllTickets()) === 1);
echo "Test 4 : aucun ticket supplémentaire créé." . PHP_EOL;

// 5. Fermer un ticket ouvert
$service->closeTicket($ticket->getId());

// 6. Vérifier son statut
assert($ticket->getStatus() === 'ferme');
echo "Tests 5 et 6 : fermeture OK." . PHP_EOL;

// 7. Tenter de fermer une deuxième fois
try {
    $service->closeTicket($ticket->getId());
    assert(false);
} catch (RuntimeException $e) {
    echo "Test 7 : seconde fermeture refusée." . PHP_EOL;
}

// 8. Vérifier que le ticket reste fermé
assert($ticket->getStatus() === 'ferme');
echo "Test 8 : statut toujours fermé." . PHP_EOL;

// 9. Consulter un ticket inexistant
try {
    $service->getTicket(999);
    assert(false);
} catch (RuntimeException $e) {
    echo "Test 9 : ticket inexistant signalé." . PHP_EOL;
}

// 10. Vérifier que le ticket existe toujours après les erreurs
assert(count($service->getAllTickets()) === 1);
echo "Test 10 : données conservées." . PHP_EOL;

echo PHP_EOL . "Tous les tests du service sont terminés !" . PHP_EOL;
