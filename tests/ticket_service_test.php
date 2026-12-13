
<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Entities/User.php';
require_once __DIR__ . '/../app/Entities/Client.php';
require_once __DIR__ . '/../app/Entities/Ticket.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';
require_once __DIR__ . '/../app/Services/TicketService.php';

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use InvalidArgumentException;

$pdo = Database::getConnection();
$repository = new TicketRepository();
$service = new TicketService($repository);

// Créer un utilisateur temporaire
$email = 'test_service_' . uniqid() . '@example.com';

$statement = $pdo->prepare("
    INSERT INTO users (firstname, lastname, email, password, role)
    VALUES (:firstname, :lastname, :email, :password, 'user')
");

$statement->execute([
    'firstname' => 'Test',
    'lastname' => 'Service',
    'email' => $email,
    'password' => password_hash('test123', PASSWORD_DEFAULT)
]);

$userId = (int) $pdo->lastInsertId();

$user = new Client(
    $userId,
    'Service',
    'Test',
    $email
);

$ticketId = null;

try {

    // TEST 1 : création valide
    echo "\nTEST 1 - Création valide\n";

    $ticket = new Ticket(
        0,
        'Ordinateur en panne',
        'Mon ordinateur ne démarre plus.',
        $user,
        'normal'
    );

    $ticketId = $service->createTicket($ticket);

    echo "Ticket créé avec ID : $ticketId\n";

    // TEST 2 : présence en base
    echo "\nTEST 2 - Vérification en base\n";

    $result = $service->getTicket($ticketId);

    if ($result !== null) {
        echo "Ticket retrouvé dans MySQL.\n";
    }

    // TEST 3 : titre vide
    echo "\nTEST 3 - Titre vide\n";

    try {
        new Ticket(0, '', 'Description suffisamment longue.', $user);
    } catch (InvalidArgumentException $e) {
        echo "Refus confirmé : " . $e->getMessage() . "\n";
    }

    // TEST 4 : description trop courte
    echo "\nTEST 4 - Description trop courte\n";

    try {
        $shortTicket = new Ticket(
            0,
            'Titre valide',
            'Court',
            $user
        );

        $service->createTicket($shortTicket);

    } catch (InvalidArgumentException $e) {
        echo "Refus confirmé : " . $e->getMessage() . "\n";
    }

    // TEST 5 : priorité inconnue
    echo "\nTEST 5 - Priorité inconnue\n";

    try {
        new Ticket(
            0,
            'Titre valide',
            'Description suffisamment longue.',
            $user,
            'impossible'
        );
    } catch (InvalidArgumentException $e) {
        echo "Refus confirmé : " . $e->getMessage() . "\n";
    }

} finally {

    // Nettoyage des données de test
    if ($ticketId !== null) {
        $repository->delete($ticketId);
    }

    $deleteUser = $pdo->prepare(
        "DELETE FROM users WHERE id = :id"
    );

    $deleteUser->execute(['id' => $userId]);

    echo "\nNettoyage terminé.\n";
}
