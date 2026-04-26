<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion SANS base de données
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

// Script SQL
$sql_commands = array(
    "CREATE DATABASE IF NOT EXISTS ecommerce",
    "USE ecommerce",
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL,
        role ENUM('customer', 'admin') DEFAULT 'customer',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description LONGTEXT,
        price DECIMAL(10, 2) NOT NULL,
        category VARCHAR(100),
        image VARCHAR(255),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        UNIQUE KEY unique_user_product (user_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_price DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50),
        status ENUM('pending', 'paid', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        user_id INT NOT NULL,
        rating INT CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    "INSERT INTO users (email, password, name, role) VALUES ('admin@ecommerce.fr', '\$2y\$10\$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36p4rWG2', 'Admin', 'admin')",
    "INSERT INTO users (email, password, name, role) VALUES ('customer@ecommerce.fr', '\$2y\$10\$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36p4rWG2', 'Client', 'customer')",
    "INSERT INTO products (name, description, price, category, stock) VALUES ('Laptop Pro', 'Ordinateur portable haute performance avec processeur dernière génération, 16GB RAM et SSD 512GB', 1299.99, 'Électronique', 10)",
    "INSERT INTO products (name, description, price, category, stock) VALUES ('Souris sans fil', 'Souris ergonomique avec connexion sans fil 2.4GHz, autonomie 18 mois', 49.99, 'Accessoires', 50)",
    "INSERT INTO products (name, description, price, category, stock) VALUES ('Clavier mécanique', 'Clavier gaming avec rétroéclairage RGB personnalisable et touches programmables', 149.99, 'Accessoires', 30)",
    "INSERT INTO products (name, description, price, category, stock) VALUES ('Moniteur 4K', 'Moniteur 32 pouces Ultra HD 4K avec taux de rafraîchissement 60Hz', 599.99, 'Électronique', 5)",
    "INSERT INTO products (name, description, price, category, stock) VALUES ('Casque audio', 'Casque Bluetooth avec réduction de bruit active et autonomie 30h', 199.99, 'Audio', 25)"
);

$success = true;
$messages = array();

foreach ($sql_commands as $cmd) {
    if (!$conn->query($cmd)) {
        $success = false;
        $messages[] = "❌ Erreur: " . $conn->error;
    } else {
        $messages[] = "✅ Commande exécutée";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - E-Commerce</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .messages {
            margin: 20px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        .message {
            padding: 10px;
            margin: 5px 0;
            border-radius: 4px;
            font-size: 0.95rem;
        }
        .success {
            background: #d4edda;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
        }
        .button-group {
            text-align: center;
            margin-top: 20px;
        }
        a, button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin: 5px;
        }
        a:hover, button:hover {
            background: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
        }
        .result.ok {
            background: #d4edda;
            color: #155724;
        }
        .result.error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛍️ Installation E-Commerce</h1>
        
        <div class="messages">
            <?php foreach ($messages as $msg): ?>
                <div class="message <?php echo strpos($msg, '❌') !== false ? 'error' : 'success'; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="result <?php echo $success ? 'ok' : 'error'; ?>">
            <?php echo $success ? '✅ Base de données créée avec succès!' : '❌ Erreur lors de la création'; ?>
        </div>

        <div class="button-group">
            <a href="/ecommerce/public/">Accéder au site</a>
            <a href="/ecommerce/public/login.php">Se connecter</a>
        </div>
    </div>
</body>
</html>
