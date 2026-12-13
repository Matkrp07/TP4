<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    // 1. Créer un ticket
    public function createTicket(
        string $title,
        string $description,
        User $user
    ): Ticket {

        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException('La description est obligatoire.');
        }

        // Générer un nouvel identifiant
        $tickets = $this->repository->findAll();

        $id = 1;

        foreach ($tickets as $ticket) {
            if ($ticket->getId() >= $id) {
                $id = $ticket->getId() + 1;
            }
        }

        $ticket = new Ticket($id, $title, $description, $user);

        return $this->repository->save($ticket);
    }

    // 2. Consulter un ticket
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new RuntimeException('Ticket introuvable.');
        }

        return $ticket;
    }

    // 3. Consulter tous les tickets
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    // 4. Fermer un ticket
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new RuntimeException('Ce ticket est déjà fermé.');
        }

        $ticket->close();

        return $ticket;
    }

    // 5. Supprimer un ticket
    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }
}
