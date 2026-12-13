<?php

namespace App\Entities;

use InvalidArgumentException;

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $status;
    private User $creator;

    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas être vide.');
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException('La description ne peut pas être vide.');
        }

        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->creator = $creator;
        $this->status = 'ouvert';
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }
}
