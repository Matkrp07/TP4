<?php

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];


// Charger les classes nécessaires
require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';
require_once __DIR__ . '/../app/Services/TicketService.php';

use App\Repositories\TicketRepository;
use App\Services\TicketService;

// Récupérer les tickets
$repository = new TicketRepository();
$service = new TicketService($repository);

if ($user['role'] === 'user') {
    $tickets = $service->getTicketsByUser((int) $user['id']);
} else {
    $tickets = $service->getAllTickets();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Helpdesk</title>
</head>

<body>

    <h1>Bienvenue sur le Helpdesk</h1>

    <p>
        Bonjour
        <?= htmlspecialchars($user['firstname'], ENT_QUOTES, 'UTF-8') ?>
        <?= htmlspecialchars($user['lastname'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Email :
        <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Rôle :
        <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <a href="logout.php">Se déconnecter</a>

    <hr>

    <h2>Liste des tickets</h2>

    <?php if (empty($tickets)): ?>

        <p>Aucun ticket disponible.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($tickets as $ticket): ?>

                    <tr>
                        <td><?= htmlspecialchars((string) $ticket['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($ticket['priority'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($ticket['status'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

</body>
</html>
