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
            // Get all organizations or single organization
            if (isset($_GET['id'])) {
                $stmt = $conn->prepare("SELECT * FROM organization WHERE Org_ID = ?");
                $stmt->execute([$_GET['id']]);
                $org = $stmt->fetch();
                echo json_encode(['success' => true, 'data' => $org]);
            } else {
                $stmt = $conn->query("SELECT * FROM organization ORDER BY Org_Name ASC");
                $orgs = $stmt->fetchAll();
                echo json_encode(['success' => true, 'data' => $orgs]);
            }
            break;
            
        case 'POST':
            // Create new organization
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("INSERT INTO organization (Org_Name, Type, Org_Phone, Org_Email, Org_Address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['Org_Name'],
                $data['Type'],
                $data['Org_Phone'],
                $data['Org_Email'] ?? null,
                $data['Org_Address'] ?? null
            ]);
            echo json_encode(['success' => true, 'message' => 'Organization added successfully', 'id' => $conn->lastInsertId()]);
            break;
            
        case 'PUT':
            // Update organization
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("UPDATE organization SET Org_Name = ?, Type = ?, Org_Phone = ?, Org_Email = ?, Org_Address = ? WHERE Org_ID = ?");
            $stmt->execute([
                $data['Org_Name'],
                $data['Type'],
                $data['Org_Phone'],
                $data['Org_Email'] ?? null,
                $data['Org_Address'] ?? null,
                $data['Org_ID']
            ]);
            echo json_encode(['success' => true, 'message' => 'Organization updated successfully']);
            break;
            
        case 'DELETE':
            // Delete organization
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("DELETE FROM organization WHERE Org_ID = ?");
            $stmt->execute([$data['Org_ID']]);
            echo json_encode(['success' => true, 'message' => 'Organization deleted successfully']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}


