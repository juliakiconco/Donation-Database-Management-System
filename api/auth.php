<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE Admin_email = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['Admin_password'])) {
            $_SESSION['admin_id'] = $user['Admin_id'];
            $_SESSION['admin_username'] = $user['Admin_email'];
            $_SESSION['admin_name'] = $user['Admin_name'];
            
            // Update last login
            $updateStmt = $conn->prepare("UPDATE admin SET last_login = NOW() WHERE Admin_id = ?");
            $updateStmt->execute([$user['Admin_id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['Admin_id'],
                    'username' => $user['Admin_email'],
                    'full_name' => $user['Admin_name']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}


