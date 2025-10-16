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
            // Get all donations with donor and org info
            $stmt = $conn->query("
                SELECT d.*, 
                       dr.Donor_Name, dr.Donor_Email,
                       o.Org_Name, o.Type as Org_Type,
                       md.Amount, md.Payment_method, md.Transaction_id,
                       ikd.Item_description, ikd.Quantity, ikd.Delivery_status
                FROM donation d 
                JOIN donor dr ON d.Donor_id = dr.Donor_ID 
                JOIN organization o ON d.Org_id = o.Org_ID
                LEFT JOIN monetary_donation md ON d.Donation_id = md.Donation_id
                LEFT JOIN in_kind_donation ikd ON d.Donation_id = ikd.Donation_id
                ORDER BY d.Date DESC
            ");
            $donations = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $donations]);
            break;
            
        case 'POST':
            // Create new donation
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Start transaction
            $conn->beginTransaction();
            
            try {
                // Insert into donation table
                $stmt = $conn->prepare("INSERT INTO donation (Donor_id, Org_id, Donation_type, Description, Date, Status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data['Donor_id'],
                    $data['Org_id'],
                    $data['Donation_type'],
                    $data['Description'],
                    $data['Date'],
                    $data['Status'] ?? 'Pending'
                ]);
                
                $donationId = $conn->lastInsertId();
                
                // Insert into appropriate donation detail table
                if ($data['Donation_type'] === 'Monetary') {
                    $stmt = $conn->prepare("INSERT INTO monetary_donation (Donation_id, Amount, Payment_method, Transaction_id) VALUES (?, ?, ?, ?)");
                    $stmt->execute([
                        $donationId,
                        $data['Amount'],
                        $data['Payment_method'],
                        $data['Transaction_id']
                    ]);
                } else if ($data['Donation_type'] === 'In-Kind') {
                    $stmt = $conn->prepare("INSERT INTO in_kind_donation (Donation_id, Item_description, Quantity, Delivery_status) VALUES (?, ?, ?, ?)");
                    $stmt->execute([
                        $donationId,
                        $data['Item_description'],
                        $data['Quantity'],
                        $data['Delivery_status'] ?? 'Pending'
                    ]);
                }
                
                $conn->commit();
                echo json_encode(['success' => true, 'message' => 'Donation added successfully', 'id' => $donationId]);
            } catch (Exception $e) {
                $conn->rollBack();
                throw $e;
            }
            break;
            
        case 'PUT':
            // Update donation
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Start transaction
            $conn->beginTransaction();
            
            try {
                // Update donation table
                $stmt = $conn->prepare("UPDATE donation SET Donor_id = ?, Org_id = ?, Donation_type = ?, Description = ?, Date = ?, Status = ? WHERE Donation_id = ?");
                $stmt->execute([
                    $data['Donor_id'],
                    $data['Org_id'],
                    $data['Donation_type'],
                    $data['Description'],
                    $data['Date'],
                    $data['Status'],
                    $data['Donation_id']
                ]);
                
                // Delete old detail records
                $conn->prepare("DELETE FROM monetary_donation WHERE Donation_id = ?")->execute([$data['Donation_id']]);
                $conn->prepare("DELETE FROM in_kind_donation WHERE Donation_id = ?")->execute([$data['Donation_id']]);
                
                // Insert new detail record
                if ($data['Donation_type'] === 'Monetary') {
                    $stmt = $conn->prepare("INSERT INTO monetary_donation (Donation_id, Amount, Payment_method, Transaction_id) VALUES (?, ?, ?, ?)");
                    $stmt->execute([
                        $data['Donation_id'],
                        $data['Amount'],
                        $data['Payment_method'],
                        $data['Transaction_id']
                    ]);
                } else if ($data['Donation_type'] === 'In-Kind') {
                    $stmt = $conn->prepare("INSERT INTO in_kind_donation (Donation_id, Item_description, Quantity, Delivery_status) VALUES (?, ?, ?, ?)");
                    $stmt->execute([
                        $data['Donation_id'],
                        $data['Item_description'],
                        $data['Quantity'],
                        $data['Delivery_status'] ?? 'Pending'
                    ]);
                }
                
                $conn->commit();
                echo json_encode(['success' => true, 'message' => 'Donation updated successfully']);
            } catch (Exception $e) {
                $conn->rollBack();
                throw $e;
            }
            break;
            
        case 'DELETE':
            // Delete donation (cascade will handle detail tables)
            $data = json_decode(file_get_contents('php://input'), true);
            $stmt = $conn->prepare("DELETE FROM donation WHERE Donation_id = ?");
            $stmt->execute([$data['Donation_id']]);
            echo json_encode(['success' => true, 'message' => 'Donation deleted successfully']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
