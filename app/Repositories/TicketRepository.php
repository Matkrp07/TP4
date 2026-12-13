<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use PDO;

class TicketRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // 1. Récupérer tous les tickets
    public function findAll(): array
    {
        $sql = "
            SELECT *
            FROM tickets
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll();
    }

    // 2. Récupérer un ticket par son identifiant
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $result = $statement->fetch();

        return $result ?: null;
    }

    // 3. Récupérer les tickets d'un utilisateur
    public function findByUserId(int $userId): array
    {
        $sql = "
            SELECT *
            FROM tickets
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'user_id' => $userId
        ]);

        return $statement->fetchAll();
    }

    // 4. Créer un ticket
    public function create(Ticket $ticket): int
    {
        $sql = "
            INSERT INTO tickets
            (title, description, priority, status, user_id)
            VALUES
            (:title, :description, :priority, :status, :user_id)
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'user_id' => $ticket->getUserId()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // 5. Modifier un ticket
    public function update(Ticket $ticket): bool
    {
        $sql = "
            UPDATE tickets
            SET
                title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'id' => $ticket->getId()
        ]);

        return $statement->rowCount() > 0;
    }

    // 6. Supprimer un ticket
    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM tickets
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        return $statement->rowCount() > 0;
    }


    // 7. Modifier le statut d'un ticket
    public function updateStatus(int $id, string $status): bool
    {
        $sql = "
            UPDATE tickets
            SET status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'status' => $status,
            'id' => $id
        ]);

        return $statement->rowCount() > 0;
    }

}
