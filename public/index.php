<?php
declare(strict_types=1);

$message = "Hello from my first PHP project";




class Database {

    private PDO $conn;

    public function __construct()
    {
        $host = getenv('DB_HOST');
        $port = getenv('DB_PORT');
        $database = getenv('DB_DATABASE');
        $username = getenv('DB_USERNAME');
        $password = getenv("DB_PASSWORD");
        if(
            $host===false ||
            $port === false ||
            $username === false ||
            $database ===false ||
            $password === false
        ) {
            throw new RuntimeException('Missin database configuration.');
        }

        $dsn = "mysql:host=$host;port=$port;dbname=$database;charest=utf8mb4";

        $this-> conn = new PDO($dsn, $username,$password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
    public function getConnection(): PDO 
    {
        return $this->conn;
    }


}

$database = new Database();
$pdo =$database->getConnection();

echo $pdo -> query('SELECT VERSION()')-> fetchColumn();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Learning</title>
</head>
<body>

    <h1>PHP Learning</h1>

    <p><?= $message ?></p>

</body>
</html>