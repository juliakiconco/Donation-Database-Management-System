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

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // Get all donors or single donor
            if (isset($_GET['id'])) {
                $stmt = $conn->prepare("SELECT Donor_ID, Donor_Name, Donor_Email, Donor_Phone, Donor_Address, created_at FROM donor WHERE Donor_ID = ?");
                $stmt->execute([$_GET['id']]);
                $donor = $stmt->fetch();
                echo json_encode(['success' => true, 'data' => $donor]);
            } else {
                $stmt = $conn->query("SELECT Donor_ID, Donor_Name, Donor_Email, Donor_Phone, Donor_Address, created_at FROM donor ORDER BY Donor_Name ASC");
                $donors = $stmt->fetchAll();
                echo json_encode(['success' => true, 'data' => $donors]);
            }
            break;
            
        case 'POST':
            // Create new donor
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Check if email already exists
            $checkStmt = $conn->prepare("SELECT Donor_ID FROM donor WHERE Donor_Email = ?");
            $checkStmt->execute([$data['Donor_Email']]);
            if ($checkStmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Email already exists']);
                exit;
            }
            
            // Hash password
            $hashedPassword = password_hash($data['Donor_Password'], PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO donor (Donor_Name, Donor_Email, Donor_Password, Donor_Phone, Donor_Address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['Donor_Name'],
                $data['Donor_Email'],
                $hashedPassword,
                $data['Donor_Phone'],
                $data['Donor_Address'] ?? null
            ]);
            echo json_encode(['success' => true, 'message' => 'Donor added successfully', 'id' => $conn->lastInsertId()]);
            break;
            
        case 'PUT':
            // Update donor
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Hash password if provided
            if (isset($data['Donor_Password']) && !empty($data['Donor_Password'])) {
                $hashedPassword = password_hash($data['Donor_Password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE donor SET Donor_Name = ?, Donor_Email = ?, Donor_Password = ?, Donor_Phone = ?, Donor_Address = ? WHERE Donor_ID = ?");
                $stmt->execute([
                    $data['Donor_Name'],
                    $data['Donor_Email'],
                    $hashedPassword,
                    $data['Donor_Phone'],
                    $data['Donor_Address'] ?? null,
                    $data['Donor_ID']
                ]);
            } else {
                $stmt = $conn->prepare("UPDATE donor SET Donor_Name = ?, Donor_Email = ?, Donor_Phone = ?, Donor_Address = ? WHERE Donor_ID = ?");
                $stmt->execute([
                    $data['Donor_Name'],
                    $data['Donor_Email'],
                    $data['Donor_Phone'],
                    $data['Donor_Address'] ?? null,
                    $data['Donor_ID']
                ]);
            }
            echo json_encode(['success' => true, 'message' => 'Donor updated successfully']);
            break;
            
        case 'DELETE':
            // Delete donor
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("DELETE FROM donor WHERE Donor_ID = ?");
            $stmt->execute([$data['Donor_ID']]);
            echo json_encode(['success' => true, 'message' => 'Donor deleted successfully']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
