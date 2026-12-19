<?php
include 'db.php';

$stmt = $pdo->query("SELECT first_name, last_name FROM members");

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members</title>
</head>
<body>
    
    <h1>Library Members</h1>


    <?php foreach ($members as $member): ?>
        <p>
            <?= $member['first_name'] ?>
            <?= $member['last_name'] ?>
        </p>
    <?php endforeach; ?>
</body>
</html>