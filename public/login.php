<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/UserRepository.php';
require_once __DIR__ . '/../app/Services/AuthService.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $repository = new UserRepository();
    $authService = new AuthService($repository);

    $user = $authService->authenticate($email, $password);

    if ($user !== null) {

        // Régénérer l'identifiant de session
        session_regenerate_id(true);

        // Enregistrer les informations utiles
        $_SESSION['user'] = [
            'id' => $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: index.php');
        exit;

    } else {
        $error = 'Identifiants incorrects.';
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
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST">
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
