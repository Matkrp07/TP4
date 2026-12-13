
<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Entities/User.php';
require_once __DIR__ . '/../app/Entities/Client.php';
require_once __DIR__ . '/../app/Entities/Ticket.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

$pdo = Database::getConnection();
$repository = new TicketRepository();

echo "=== TESTS CRUD TICKET ===" . PHP_EOL;

// 1. Créer un utilisateur de test
$email = 'test_' . bin2hex(random_bytes(4)) . '@example.fr';

$sql = "INSERT INTO users (firstname, lastname, email, password, role)
        VALUES (:firstname, :lastname, :email, :password, :role)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'firstname' => 'Paul',
    'lastname' => 'Test',
    'email' => $email,
    'password' => password_hash('test123', PASSWORD_DEFAULT),
    'role' => 'user'
]);

$userId = (int) $pdo->lastInsertId();

$user = new Client(
    $userId,
    'Test',
    'Paul',
    $email
);

echo "1. Utilisateur créé : OK" . PHP_EOL;

$ticket = new Ticket(
    0,
    "Impossible d'accéder à l'espace utilisateur",
    'Mon ordinateur ne démarre plus.',
    $user,
    'normal'
);

$ticketId = $repository->create($ticket);

echo "2. Création du ticket : "
    . ($ticketId > 0 ? "OK" : "ÉCHEC") . PHP_EOL;

// 3. Vérifier sa présence en base
$result = $repository->findById($ticketId);

echo "3. Vérification en base : "
    . ($result !== null ? "OK" : "ÉCHEC") . PHP_EOL;

$apostropheTest = $result['title'] === "Impossible d'accéder à l'espace utilisateur";

echo "Test apostrophe dans le titre : "
    . ($apostropheTest ? "OK" : "ÉCHEC") . PHP_EOL;
// 4. Récupérer le ticket par son identifiant
$result = $repository->findById($ticketId);

echo "4. Recherche par ID : "
    . ($result['id'] == $ticketId ? "OK" : "ÉCHEC") . PHP_EOL;

// 5. Modifier le titre et la priorité
$updatedTicket = new Ticket(
    $ticketId,
    'Ordinateur réparé',
    'Le problème de démarrage est résolu.',
    $user,
    'high'
);

$updated = $repository->update($updatedTicket);

echo "5. Modification du ticket : "
    . ($updated ? "OK" : "ÉCHEC") . PHP_EOL;

// 6. Vérifier les modifications
$result = $repository->findById($ticketId);

$modified = $result['title'] === 'Ordinateur réparé'
    && $result['priority'] === 'high';

echo "6. Vérification des modifications : "
    . ($modified ? "OK" : "ÉCHEC") . PHP_EOL;

// 7. Supprimer le ticket
$deleted = $repository->delete($ticketId);

echo "7. Suppression du ticket : "
    . ($deleted ? "OK" : "ÉCHEC") . PHP_EOL;

// 8. Vérifier qu'il n'existe plus
$result = $repository->findById($ticketId);

echo "8. Vérification de la suppression : "
    . ($result === null ? "OK" : "ÉCHEC") . PHP_EOL;

// 9. Tester un identifiant inexistant
$result = $repository->findById(999999);

echo "9. Recherche d'un ID inexistant : "
    . ($result === null ? "OK" : "ÉCHEC") . PHP_EOL;

// Nettoyage de l'utilisateur temporaire
$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute(['id' => $userId]);

echo PHP_EOL . "=== FIN DES TESTS ===" . PHP_EOL;
