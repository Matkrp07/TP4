<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\User;
use App\Entities\Ticket;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    // Afficher la liste des tickets
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    // Afficher le détail d'un ticket
    public function show(int $id): Ticket
    {
        return $this->ticketService->getTicket($id);
    }

    // Créer un ticket
    public function store(string $title, string $description, User $user): Ticket
    {
        return $this->ticketService->createTicket($title, $description, $user);
    }

    // Fermer un ticket
    public function close(int $id): Ticket
    {
        return $this->ticketService->closeTicket($id);
    }
}
