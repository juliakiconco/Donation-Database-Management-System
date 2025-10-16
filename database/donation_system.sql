-- Donation Management System Database Schema
-- Created for MySQL - Based on User Requirements

CREATE DATABASE IF NOT EXISTS donation_system;
USE donation_system;

-- Table: DONOR
CREATE TABLE IF NOT EXISTS donor (
    Donor_ID INT AUTO_INCREMENT PRIMARY KEY,
    Donor_Name VARCHAR(100) NOT NULL,
    Donor_Email VARCHAR(100) NOT NULL UNIQUE,
    Donor_Password VARCHAR(255) NOT NULL,
    Donor_Phone VARCHAR(15) NOT NULL,
    Donor_Address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (Donor_Email),
    INDEX idx_phone (Donor_Phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: ORGANIZATION
CREATE TABLE IF NOT EXISTS organization (
    Org_ID INT AUTO_INCREMENT PRIMARY KEY,
    Org_Name VARCHAR(100) NOT NULL,
    Type VARCHAR(100) NOT NULL,
    Org_Phone VARCHAR(15) NOT NULL,
    Org_Email VARCHAR(100),
    Org_Address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_org_name (Org_Name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: ADMIN
CREATE TABLE IF NOT EXISTS admin (
    Admin_id INT AUTO_INCREMENT PRIMARY KEY,
    Admin_name VARCHAR(100) NOT NULL,
    Admin_email VARCHAR(100) NOT NULL UNIQUE,
    Admin_password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_admin_email (Admin_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: DONATION
CREATE TABLE IF NOT EXISTS donation (
    Donation_id INT AUTO_INCREMENT PRIMARY KEY,
    Donor_id INT NOT NULL,
    Org_id INT NOT NULL,
    Donation_type VARCHAR(100) NOT NULL,
    Description VARCHAR(100) NOT NULL,
    Date DATE NOT NULL,
    Status VARCHAR(10) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (Donor_id) REFERENCES donor(Donor_ID) ON DELETE CASCADE,
    FOREIGN KEY (Org_id) REFERENCES organization(Org_ID) ON DELETE CASCADE,
    INDEX idx_donor_id (Donor_id),
    INDEX idx_org_id (Org_id),
    INDEX idx_date (Date),
    INDEX idx_status (Status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: MONETARY_DONATION
CREATE TABLE IF NOT EXISTS monetary_donation (
    Donation_id INT PRIMARY KEY,
    Amount DECIMAL(10, 2) NOT NULL,
    Payment_method VARCHAR(25) NOT NULL,
    Transaction_id VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Donation_id) REFERENCES donation(Donation_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: IN_KIND_DONATION
CREATE TABLE IF NOT EXISTS in_kind_donation (
    Donation_id INT PRIMARY KEY,
    Item_description VARCHAR(100) NOT NULL,
    Quantity INT NOT NULL,
    Delivery_status VARCHAR(10) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Donation_id) REFERENCES donation(Donation_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO admin (Admin_name, Admin_email, Admin_password) VALUES
('System Administrator', 'admin@donationsystem.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Organizations
INSERT INTO organization (Org_Name, Type, Org_Phone, Org_Email, Org_Address) VALUES
('Hope Foundation', 'Non-Profit', '+1234567890', 'info@hopefoundation.org', '123 Charity Street, City'),
('Community Care Center', 'Charity', '+1234567891', 'contact@communitycare.org', '456 Helping Avenue, City'),
('Education Support Fund', 'Educational', '+1234567892', 'info@educationfund.org', '789 Learning Lane, City');

-- Sample Donors
INSERT INTO donor (Donor_Name, Donor_Email, Donor_Password, Donor_Phone, Donor_Address) VALUES
('John Smith', 'john.smith@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1234567890', '123 Main Street'),
('Jane Doe', 'jane.doe@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1234567891', '456 Oak Avenue'),
('Michael Johnson', 'michael.j@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1234567892', '789 Pine Road');

-- Sample Donations
INSERT INTO donation (Donor_id, Org_id, Donation_type, Description, Date, Status) VALUES
(1, 1, 'Monetary', 'Monthly donation for food program', '2024-01-15', 'Completed'),
(2, 2, 'In-Kind', 'Clothing donation for families', '2024-01-20', 'Completed'),
(3, 1, 'Monetary', 'Emergency relief fund', '2024-02-01', 'Completed'),
(1, 3, 'Monetary', 'Scholarship fund contribution', '2024-02-15', 'Completed'),
(2, 2, 'In-Kind', 'Food items for distribution', '2024-03-01', 'Pending'),
(3, 1, 'Monetary', 'Medical supplies fund', '2024-03-10', 'Completed');

-- Sample Monetary Donations
INSERT INTO monetary_donation (Donation_id, Amount, Payment_method, Transaction_id) VALUES
(1, 500.00, 'Credit Card', 'TXN001'),
(3, 1000.00, 'Bank Transfer', 'TXN002'),
(4, 750.00, 'Online Payment', 'TXN003'),
(6, 250.00, 'Credit Card', 'TXN004');

-- Sample In-Kind Donations
INSERT INTO in_kind_donation (Donation_id, Item_description, Quantity, Delivery_status) VALUES
(2, 'Winter Clothing Sets', 50, 'Completed'),
(5, 'Canned Food Items', 200, 'Pending');
