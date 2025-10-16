<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("SELECT * FROM donor WHERE Donor_Email = ?");
        $stmt->execute([$email]);
        $donor = $stmt->fetch();
        
        if ($donor && password_verify($password, $donor['Donor_Password'])) {
            $_SESSION['donor_id'] = $donor['Donor_ID'];
            $_SESSION['donor_name'] = $donor['Donor_Name'];
            $_SESSION['donor_email'] = $donor['Donor_Email'];
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'donor' => [
                    'Donor_ID' => $donor['Donor_ID'],
                    'Donor_Name' => $donor['Donor_Name'],
                    'Donor_Email' => $donor['Donor_Email']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}

