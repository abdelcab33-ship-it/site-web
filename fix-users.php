<?php
// Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Désactiver les contraintes FK temporairement
$conn->query("SET FOREIGN_KEY_CHECKS=0");

// Créer un hash correct pour "password"
$password_hash = password_hash('password', PASSWORD_DEFAULT);

// Mettre à jour les utilisateurs
$sql = "DELETE FROM users";
$conn->query($sql);

// Réactiver les contraintes FK
$conn->query("SET FOREIGN_KEY_CHECKS=1");

$sql = "INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $email, $password, $name, $role);

// Admin
$email = "admin@ecommerce.fr";
$password = $password_hash;
$name = "Admin";
$role = "admin";
$stmt->execute();

// Client
$email = "customer@ecommerce.fr";
$password = $password_hash;
$name = "Client";
$role = "customer";
$stmt->execute();

$stmt->close();
$conn->close();

?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Correction - E-Commerce</title>
    <style>
        body { font-family: 'Segoe UI'; max-width: 600px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 8px; }
        h1 { text-align: center; }
        .success { color: #28a745; font-weight: bold; text-align: center; }
        a { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 20px; }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Utilisateurs mis à jour</h1>
        <p style="text-align: center;">Les comptes de test ont été réinitialisés avec les mots de passe corrects.</p>
        <p style="text-align: center;">
            <strong>Admin:</strong> admin@ecommerce.fr / password<br>
            <strong>Client:</strong> customer@ecommerce.fr / password
        </p>
        <div style="text-align: center;">
            <a href="/ecommerce/public/login.php">Retour à la connexion</a>
        </div>
    </div>
</body>
</html>
