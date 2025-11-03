<?php
$host = 'localhost';
$dbname = 'mydb';
$username = 'root';  // Change to your MySQL user
$password = '';      // Change to your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$action = $_GET['action'] ?? 'read';

switch ($action) {
    case 'create_table':
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL,
            email VARCHAR(100)
        )";
        $pdo->exec($sql);
        echo "Table created.";
        break;

    case 'create':
        if ($_POST) {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$_POST['name'], $_POST['email']]);
            echo "User added.";
        } else {
            echo '<form method="POST"><input name="name" placeholder="Name"><input name="email" placeholder="Email"><button>Add</button></form>';
        }
        break;

    case 'read':
        $stmt = $pdo->query("SELECT * FROM users");
        echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
        }
        echo "</table>";
        break;

    case 'update':
        $id = $_GET['id'] ?? 1;
        if ($_POST) {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$_POST['name'], $_POST['email'], $id]);
            echo "Updated.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<form method='POST'><input name='name' value='{$user['name']}'><input name='email' value='{$user['email']}'><button>Update</button></form>";
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? 1;
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo "Deleted.";
        break;

    default:
        echo "Actions: ?action=create_table | ?action=create | ?action=read | ?action=update&id=1 | ?action=delete&id=1";
}

$pdo = null;  // Close connection
?>
