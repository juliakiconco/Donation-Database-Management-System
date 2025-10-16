<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Database Connection</h2>";

try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=donation_system;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "<p style='color:green;'>✅ Connection SUCCESSFUL!</p>";
    
    // Test query
    $stmt = $conn->query("SELECT COUNT(*) as count FROM admin");
    $result = $stmt->fetch();
    echo "<p>Admin table has " . $result['count'] . " row(s)</p>";
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ Connection FAILED!</p>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>Code:</strong> " . $e->getCode() . "</p>";
}
?>

