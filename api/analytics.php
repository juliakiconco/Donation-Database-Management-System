<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Check authentication - DISABLED FOR TESTING
// if (!isset($_SESSION['admin_id'])) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

try {
    // Total Donations
    $stmt = $conn->query("SELECT COUNT(*) as total_donations, SUM(CASE WHEN Donation_type = 'Monetary' THEN 1 ELSE 0 END) as monetary_count, SUM(CASE WHEN Donation_type = 'In-Kind' THEN 1 ELSE 0 END) as inkind_count FROM donation");
    $totals = $stmt->fetch();
    
    // Total Monetary Amount
    $stmt = $conn->query("SELECT SUM(md.Amount) as total_amount FROM donation d JOIN monetary_donation md ON d.Donation_id = md.Donation_id WHERE d.Status = 'Completed'");
    $totalAmount = $stmt->fetch();
    
    // Donations by Type
    $stmt = $conn->query("SELECT Donation_type, COUNT(*) as count FROM donation GROUP BY Donation_type");
    $byType = $stmt->fetchAll();
    
    // Donations by Status
    $stmt = $conn->query("SELECT Status, COUNT(*) as count FROM donation GROUP BY Status");
    $byStatus = $stmt->fetchAll();
    
    // Donations by Organization
    $stmt = $conn->query("
        SELECT o.Org_Name, COUNT(d.Donation_id) as donation_count, 
               COALESCE(SUM(md.Amount), 0) as total_amount
        FROM organization o
        LEFT JOIN donation d ON o.Org_ID = d.Org_id
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id AND d.Status = 'Completed'
        GROUP BY o.Org_ID
        ORDER BY donation_count DESC
    ");
    $byOrg = $stmt->fetchAll();
    
    // Monthly Donations (Last 12 months)
    $stmt = $conn->query("
        SELECT DATE_FORMAT(Date, '%Y-%m') as month, COUNT(*) as count, 
               COALESCE(SUM(md.Amount), 0) as total_amount
        FROM donation d
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id
        WHERE Date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(Date, '%Y-%m')
        ORDER BY month
    ");
    $monthly = $stmt->fetchAll();
    
    // Top Donors
    $stmt = $conn->query("
        SELECT dr.Donor_Name, dr.Donor_Email, 
               COUNT(d.Donation_id) as donation_count,
               COALESCE(SUM(md.Amount), 0) as total_donated
        FROM donor dr
        LEFT JOIN donation d ON dr.Donor_ID = d.Donor_id
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id AND d.Status = 'Completed'
        GROUP BY dr.Donor_ID
        HAVING donation_count > 0
        ORDER BY total_donated DESC
        LIMIT 10
    ");
    $topDonors = $stmt->fetchAll();
    
    // Recent Donations
    $stmt = $conn->query("
        SELECT d.*, dr.Donor_Name, o.Org_Name,
               md.Amount, md.Payment_method,
               ikd.Item_description, ikd.Quantity
        FROM donation d 
        JOIN donor dr ON d.Donor_id = dr.Donor_ID 
        JOIN organization o ON d.Org_id = o.Org_ID
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id
        LEFT JOIN in_kind_donation ikd ON d.Donation_id = ikd.Donation_id
        ORDER BY d.Date DESC 
        LIMIT 10
    ");
    $recent = $stmt->fetchAll();
    
    // Organization Statistics
    $stmt = $conn->query("
        SELECT o.Org_Name, o.Type,
               COUNT(d.Donation_id) as total_donations,
               COUNT(CASE WHEN d.Status = 'Completed' THEN 1 END) as completed_donations,
               COALESCE(SUM(CASE WHEN d.Status = 'Completed' THEN md.Amount ELSE 0 END), 0) as total_amount
        FROM organization o
        LEFT JOIN donation d ON o.Org_ID = d.Org_id
        LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id
        GROUP BY o.Org_ID
    ");
    $orgStats = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'totals' => $totals,
            'totalAmount' => $totalAmount,
            'byType' => $byType,
            'byStatus' => $byStatus,
            'byOrg' => $byOrg,
            'monthly' => $monthly,
            'topDonors' => $topDonors,
            'recent' => $recent,
            'orgStats' => $orgStats
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
