<?php

declare(strict_types=1);

// session security configuration
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/config.php';

// already authenticated?

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// CSRF token => csrf token =>

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $error = 'Invalid request. Please refresh the page.';
    } else {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($email) || !is_string($password)) {

            $error = 'Invalid email or password.';

        } else {

            $email = trim($email);

            if (
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                $password === ''
            ) {
                $error = 'Invalid email or password.';
            } else {

                try {

                    $stmt = $pdo->prepare(
                        'SELECT id, full_name, email, password_hash, role
                         FROM users
                         WHERE email = :email
                         LIMIT 1'
                    );

                    $stmt->execute([
                        'email' => $email
                    ]);

                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (
                        $user &&
                        password_verify($password, $user['password_hash'])
                    ) {

                        // prevent session fixation
                        session_regenerate_id(true);

                        $_SESSION['user_id'] = (int) $user['id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_role'] = $user['role'];

                        unset($_SESSION['csrf_token']);

                        header('Location: index.php');
                        exit;

                    }

                    $error = 'Invalid email or password.';

                } catch (PDOException $e) {

                    error_log('Login error: ' . $e->getMessage());

                    $error = 'Unable to sign in right now. Please try again.';
                }
            }
        }
    }
}

$emailValue = htmlspecialchars(
    $email,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BiblioTech</title>
    <link rel="stylesheet" href="style.css">

    
</head>

<body>

    <main class="login-card">

        <h1>BiblioTech</h1>

        <p class="subtitle">
            Sign in to your librarian account.
        </p>

        <?php if ($error !== ''): ?>
            <div class="error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-group">

                <label for="email">Email address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= $emailValue ?>"
                    placeholder="librarian@example.com"
                    autocomplete="username"
                    maxlength="254"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit">
                Sign In
            </button>

        </form>

    </main>

</body>
</html>