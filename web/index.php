<?php
$host = 'db';
$db   = 'appdb';
$user = 'appuser';
$pass = 'apppass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

echo "<h1>TP Docker Compose</h1>";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Crée une table si elle n'existe pas
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        content VARCHAR(255) NOT NULL
    )");

    // Insère un message si la table est vide
    $count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("INSERT INTO messages (content) VALUES ('Bonjour depuis la base de données !')");
    }

    // Lit et affiche les messages
    $rows = $pdo->query("SELECT id, content FROM messages")->fetchAll(PDO::FETCH_ASSOC);

    echo "<p>Connexion DB : <strong>OK</strong></p>";
    echo "<ul>";
    foreach ($rows as $row) {
        echo "<li>#{$row['id']} - {$row['content']}</li>";
    }
    echo "</ul>";

} catch (Exception $e) {
    echo "<p>Connexion DB : <strong>ECHEC</strong></p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
