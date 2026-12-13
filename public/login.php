<?php

session_start();

require_once __DIR__ . '/csrf.php';

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/UserRepository.php';
require_once __DIR__ . '/../app/Services/AuthService.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification CSRF
    if (!verifyCsrfToken()) {
        $error = 'Jeton de sécurité invalide. Recharge la page.';
    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $repository = new UserRepository();
            $authService = new AuthService($repository);

            $user = $authService->authenticate($email, $password);

            if ($user !== null) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'firstname' => $user['firstname'],
                    'lastname' => $user['lastname'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                unset($_SESSION['csrf_token']);

                header('Location: index.php');
                exit;

            } else {
                $error = 'Identifiants incorrects.';
            }

        } catch (\Throwable $e) {
            error_log($e->getMessage());
            $error = 'Une erreur est survenue. Réessaie.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion Helpdesk</title>
</head>

<body>

    <h1>Connexion</h1>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                generateCsrfToken(),
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <label>Email :</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Mot de passe :</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
