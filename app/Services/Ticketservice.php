<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct(
        private TicketRepository $repository
    ) {
    }

    // 1. Créer un ticket
    public function createTicket(Ticket $ticket): int
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException(
                'Le titre est obligatoire.'
            );
        }

        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException(
                'La description est trop courte.'
            );
        }

        $priorities = [
            'low',
            'normal',
            'high',
            'urgent'
        ];

        if (!in_array($ticket->getPriority(), $priorities, true)) {
            throw new InvalidArgumentException(
                'Priorité invalide.'
            );
        }

        return $this->repository->create($ticket);
    }

    // 2. Consulter un ticket
    public function getTicket(int $id): array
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

    // 4. Consulter les tickets d'un utilisateur
    public function getTicketsByUser(int $userId): array
    {
        return $this->repository->findByUserId($userId);
    }

    // 5. Modifier le statut d'un ticket
    public function changeTicketStatus(int $id, string $status): bool
    {
        $this->getTicket($id);

        $statuses = [
            'open',
            'in_progress',
            'waiting',
            'closed'
        ];

        if (!in_array($status, $statuses, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        return $this->repository->updateStatus($id, $status);
    }

    // 6. Fermer un ticket
    public function closeTicket(int $id): bool
    {
        $ticket = $this->getTicket($id);

        if ($ticket['status'] === 'closed') {
            throw new RuntimeException(
                'Ce ticket est déjà fermé.'
            );
        }

        return $this->changeTicketStatus($id, 'closed');
    }

    // 7. Supprimer un ticket
    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }
}
