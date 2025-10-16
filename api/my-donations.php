<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Get donor ID from session or parameter
$donorId = $_GET['donor_id'] ?? sessionStorage.getItem('donor_id') ?? null;

if (!$donorId) {
    echo json_encode(['success' => false, 'message' => 'Donor ID required']);
    exit;
}

try {
    // Get donor's donations
    $stmt = $conn->prepare("
        SELECT d.*, 
               o.Org_Name, o.Type as Org_Type,
               md.Amount, md.Payment_method, md.Transaction_id,
               ikd.Item_description, ikd.Quantity, ikd.Delivery_status
        FROM donation d 
        JOIN organization o ON d.Org_id = o.Org_ID
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id
        LEFT JOIN in_kind_donation ikd ON d.Donation_id = ikd.Donation_id
        WHERE d.Donor_id = ?
        ORDER BY d.Date DESC
        LIMIT 10
    ");
    $stmt->execute([$donorId]);
    $donations = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $donations]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
