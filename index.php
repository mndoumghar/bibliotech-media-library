<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

startAppSession();

if (!isAuthenticated()) {
    header('Location: /login.php');
    exit;
}

header('Location: /frontend/', true, 302);
exit;
