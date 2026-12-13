<?php 

namespace App\Entities;

use InvalidArgumentException;

abstract class User
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;

    public function __construct(int $id, string $nom, string $prenom, string $email)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->nom;
    }

    public function changeEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->email = $email;
    }

    public function display(): void
    {
        echo "Utilisateur #{$this->id} : {$this->prenom} {$this->nom} ({$this->email})" . PHP_EOL;
    }
}