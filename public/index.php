<?php

// ========================================
// 1. CHARGEMENT AUTOMATIQUE DES CLASSES
// ========================================

spl_autoload_register(function (string $class): void {

    $prefix = 'App\\';

    // Vérifier que la classe appartient à App
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    // Transformer le namespace en chemin de fichier
    $relativeClass = substr($class, strlen($prefix));

    $file = __DIR__ . '/../src/'
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Importation des classes
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;


// ========================================
// 2. INITIALISATION DES COUCHES
// ========================================

$repository = new InMemoryTicketRepository();

$service = new TicketService($repository);

$controller = new TicketController($service);


// ========================================
// 3. CRÉATION DE L'UTILISATEUR
// ========================================

$user = new Client(
    1,
    'Martin',
    'Sophie',
    'sophie@example.fr'
);

echo "==================================" . PHP_EOL;
echo "       HELP DESK - IPSSI" . PHP_EOL;
echo "==================================" . PHP_EOL;


// ========================================
// 4. CRÉATION DU PREMIER TICKET
// ========================================

echo PHP_EOL . "1. CREATION DU PREMIER TICKET" . PHP_EOL;

$ticket1 = $controller->store(
    'Écran noir au démarrage',
    "L'ordinateur affiche un écran noir au démarrage.",
    $user
);

echo "Ticket #{$ticket1->getId()} créé." . PHP_EOL;


// ========================================
// 5. CRÉATION DU DEUXIÈME TICKET
// ========================================

echo PHP_EOL . "2. CREATION DU DEUXIEME TICKET" . PHP_EOL;

$ticket2 = $controller->store(
    'Problème de messagerie',
    'Impossible de recevoir les emails.',
    $user
);

echo "Ticket #{$ticket2->getId()} créé." . PHP_EOL;


// ========================================
// 6. AFFICHAGE DE LA LISTE DES TICKETS
// ========================================

echo PHP_EOL . "3. LISTE DES TICKETS" . PHP_EOL;

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    echo "#{$ticket->getId()} - "
        . $ticket->getTitle()
        . " - "
        . $ticket->getStatus()
        . PHP_EOL;
}


// ========================================
// 7. CONSULTER LE PREMIER TICKET
// ========================================

echo PHP_EOL . "4. DETAIL DU PREMIER TICKET" . PHP_EOL;

$detail = $controller->show($ticket1->getId());

echo "Titre : " . $detail->getTitle() . PHP_EOL;
echo "Description : " . $detail->getDescription() . PHP_EOL;
echo "Statut : " . $detail->getStatus() . PHP_EOL;


// ========================================
// 8. FERMER LE PREMIER TICKET
// ========================================

echo PHP_EOL . "5. FERMETURE DU PREMIER TICKET" . PHP_EOL;

$controller->close($ticket1->getId());

echo "Ticket #{$ticket1->getId()} fermé." . PHP_EOL;


// ========================================
// 9. AFFICHER A NOUVEAU LA LISTE
// ========================================

echo PHP_EOL . "6. NOUVELLE LISTE DES TICKETS" . PHP_EOL;

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    echo "#{$ticket->getId()} - "
        . $ticket->getTitle()
        . " - "
        . $ticket->getStatus()
        . PHP_EOL;
}


// ========================================
// 10. VERIFIER LE STATUT DU PREMIER TICKET
// ========================================

echo PHP_EOL . "7. VERIFICATION DU STATUT" . PHP_EOL;

$detail = $controller->show($ticket1->getId());

if ($detail->getStatus() === 'ferme') {
    echo "Le premier ticket est bien fermé." . PHP_EOL;
} else {
    echo "Erreur : le ticket n'est pas fermé." . PHP_EOL;
}


// ========================================
// 11. TENTER UNE DEUXIEME FERMETURE
// ========================================

echo PHP_EOL . "8. TEST DE SECONDE FERMETURE" . PHP_EOL;

try {

    $controller->close($ticket1->getId());

    echo "Erreur : la seconde fermeture aurait dû être refusée." . PHP_EOL;

} catch (RuntimeException $e) {

    echo "Fermeture refusée : " . $e->getMessage() . PHP_EOL;

}


echo PHP_EOL . "==================================" . PHP_EOL;
echo "       FIN DE LA DEMONSTRATION" . PHP_EOL;
echo "==================================" . PHP_EOL;
