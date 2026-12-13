<?php

// ========================================
// 1. DÉMARRAGE DE LA SESSION
// ========================================

session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// ========================================
// 2. CHARGEMENT AUTOMATIQUE DES CLASSES
// ========================================

spl_autoload_register(function (string $class): void {

    $prefix = 'App\\';

    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));

    $file = __DIR__ . '/../app/'
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// ========================================
// 3. IMPORTATION DES CLASSES
// ========================================

use App\Repositories\TicketRepository;
use App\Services\TicketService;

// ========================================
// 4. INITIALISATION DES COUCHES
// ========================================

$repository = new TicketRepository();

$service = new TicketService($repository);

// ========================================
// 5. RÉCUPÉRATION DES TICKETS
// ========================================

$tickets = $service->getAllTickets();

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Helpdesk - Accueil</title>
</head>

<body>

    <h1>HELPDESK - IPSSI</h1>

    <hr>

    <h2>
        Bienvenue
        <?= htmlspecialchars(
            $user['firstname'] . ' ' . $user['lastname'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </h2>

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

        <p>Aucun ticket enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Utilisateur</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($tickets as $ticket): ?>

                    <tr>
                        <td><?= (int) $ticket['id'] ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $ticket['title'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $ticket['description'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $ticket['priority'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $ticket['status'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>

                        <td><?= (int) $ticket['user_id'] ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>
</html>
