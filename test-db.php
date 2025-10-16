<?php
// Test database connection
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'donation_system');

try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    echo "✅ Database connection SUCCESSFUL!<br><br>";
    
    // Test query
    $stmt = $conn->query("SELECT COUNT(*) as count FROM admin");
    $result = $stmt->fetch();
    echo "✅ Admin table has " . $result['count'] . " row(s)<br>";
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM donor");
    $result = $stmt->fetch();
    echo "✅ Donor table has " . $result['count'] . " row(s)<br>";
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM donation");
    $result = $stmt->fetch();
    echo "✅ Donation table has " . $result['count'] . " row(s)<br>";
    
    echo "<br><strong>All systems working! ✅</strong>";
    
} catch(PDOException $e) {
    echo "❌ Database connection FAILED:<br>";
    echo "Error: " . $e->getMessage() . "<br><br>";
    echo "<strong>Possible solutions:</strong><br>";
    echo "1. Make sure MySQL is running in XAMPP<br>";
    echo "2. Check if the password is correct (currently set to empty)<br>";
    echo "3. Try changing DB_PASS in config/database.php<br>";
}
?>

