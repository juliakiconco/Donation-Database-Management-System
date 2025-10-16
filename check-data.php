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
    
    echo "<h2>Admin Table Data:</h2>";
    $stmt = $conn->query("SELECT Admin_id, Admin_name, Admin_email, Admin_password FROM admin");
    $admins = $stmt->fetchAll();
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password Hash</th></tr>";
    foreach($admins as $admin) {
        echo "<tr>";
        echo "<td>" . $admin['Admin_id'] . "</td>";
        echo "<td>" . $admin['Admin_name'] . "</td>";
        echo "<td>" . $admin['Admin_email'] . "</td>";
        echo "<td>" . substr($admin['Admin_password'], 0, 30) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><h2>Donor Table Data:</h2>";
    $stmt = $conn->query("SELECT Donor_ID, Donor_Name, Donor_Email, Donor_Password FROM donor");
    $donors = $stmt->fetchAll();
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password Hash</th></tr>";
    foreach($donors as $donor) {
        echo "<tr>";
        echo "<td>" . $donor['Donor_ID'] . "</td>";
        echo "<td>" . $donor['Donor_Name'] . "</td>";
        echo "<td>" . $donor['Donor_Email'] . "</td>";
        echo "<td>" . substr($donor['Donor_Password'], 0, 30) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><p style='color:green;'>✅ Database connection successful!</p>";
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>

