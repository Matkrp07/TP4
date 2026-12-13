<?php

namespace App\Entities;

use InvalidArgumentException;

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;

    private const PRIORITIES = [
        'low',
        'normal',
        'high',
        'urgent'
    ];

    private const STATUSES = [
        'open',
        'in_progress',
        'waiting',
        'closed'
    ];

    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator,
        string $priority = 'normal'
    ) {
        $this->id = $id;
        $this->changeTitle($title);
        $this->changeDescription($description);
        $this->changePriority($priority);

        $this->creator = $creator;
        $this->status = 'open';
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function getUserId(): int
    {
        return $this->creator->getId();
    }

    public function changeTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException(
                'Le titre ne peut pas être vide.'
            );
        }

        $this->title = $title;
    }

    public function changeDescription(string $description): void
    {
        if (trim($description) === '') {
            throw new InvalidArgumentException(
                'La description ne peut pas être vide.'
            );
        }

        $this->description = $description;
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException(
                'Priorité invalide.'
            );
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException(
                'Statut invalide.'
            );
        }

        $this->status = $status;
    }

    public function close(): void
    {
        $this->changeStatus('closed');
    }
}
