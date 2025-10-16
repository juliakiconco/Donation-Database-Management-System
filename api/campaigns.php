<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Check authentication
if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $stmt = $conn->query("SELECT * FROM campaigns ORDER BY created_at DESC");
            $campaigns = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $campaigns]);
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("INSERT INTO campaigns (name, description, goal_amount, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['name'],
                $data['description'] ?? null,
                $data['goal_amount'],
                $data['start_date'],
                $data['end_date'] ?? null,
                $data['status'] ?? 'Active'
            ]);
            echo json_encode(['success' => true, 'message' => 'Campaign added successfully', 'id' => $conn->lastInsertId()]);
            break;
            
        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("UPDATE campaigns SET name = ?, description = ?, goal_amount = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?");
            $stmt->execute([
                $data['name'],
                $data['description'] ?? null,
                $data['goal_amount'],
                $data['start_date'],
                $data['end_date'] ?? null,
                $data['status'],
                $data['id']
            ]);
            echo json_encode(['success' => true, 'message' => 'Campaign updated successfully']);
            break;
            
        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("DELETE FROM campaigns WHERE id = ?");
            $stmt->execute([$data['id']]);
            echo json_encode(['success' => true, 'message' => 'Campaign deleted successfully']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

