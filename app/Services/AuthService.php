<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {
    }

    // Vérifier les identifiants
    public function authenticate(
        string $email,
        string $password
    ): ?array {

        // Rechercher l'utilisateur
        $user = $this->users->findByEmail($email);

        // Vérifier si l'utilisateur existe
        if ($user === null) {
            return null;
        }

        // Vérifier le mot de passe
        if (!password_verify(
            $password,
            $user['password']
        )) {
            return null;
        }

        // Identifiants corrects
        return $user;
    }
}
