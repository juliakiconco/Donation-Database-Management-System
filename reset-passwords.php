<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=donation_system;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "<h2>Resetting Passwords...</h2>";
    
    // Reset admin password
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE admin SET Admin_password = ? WHERE Admin_email = 'admin@donationsystem.com'");
    $stmt->execute([$adminPassword]);
    echo "<p style='color:green;'>✅ Admin password reset to: admin123</p>";
    
    // Reset donor passwords
    $donorPassword = password_hash('donor123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE donor SET Donor_Password = ?");
    $stmt->execute([$donorPassword]);
    echo "<p style='color:green;'>✅ All donor passwords reset to: donor123</p>";
    
    echo "<br><h3>Login Credentials:</h3>";
    echo "<p><strong>Admin:</strong><br>";
    echo "Email: admin@donationsystem.com<br>";
    echo "Password: admin123</p>";
    
    echo "<p><strong>Donors:</strong><br>";
    echo "Email: john.smith@email.com<br>";
    echo "Password: donor123</p>";
    
    echo "<br><p style='color:blue;'>✅ All passwords have been reset!</p>";
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

