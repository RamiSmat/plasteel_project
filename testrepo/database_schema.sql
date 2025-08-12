-- Plasteel Tunisie - Feasibility Study Request Management System
-- Database Schema for Refactored Application

-- Drop existing tables if they exist
DROP TABLE IF EXISTS request_signatures;
DROP TABLE IF EXISTS request_comments;
DROP TABLE IF EXISTS request_assignees;
DROP TABLE IF EXISTS requests;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS departments;

-- Create departments table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create users table with enhanced fields
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Will store hashed passwords
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    department_id INT,
    role ENUM('USER', 'ADMIN', 'SUPERADMIN') NOT NULL DEFAULT 'USER',
    is_active BOOLEAN DEFAULT TRUE,
    security_question VARCHAR(255),
    security_answer VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Create requests table with enhanced fields
CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255) NOT NULL,
    client_name VARCHAR(255) NOT NULL,
    part_number VARCHAR(100),
    annual_quantity VARCHAR(100),
    material_type VARCHAR(100),
    mold_type VARCHAR(100),
    machine_tonnage VARCHAR(100),
    created_by INT NOT NULL, -- SUPERADMIN who created the request
    assigned_to INT, -- Department user assigned to review
    status ENUM('DRAFT', 'ASSIGNED', 'IN_REVIEW', 'APPROVED', 'DECLINED', 'VALIDATED', 'PRINTED') DEFAULT 'DRAFT',
    admin_comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    assigned_at TIMESTAMP NULL,
    submitted_at TIMESTAMP NULL,
    validated_at TIMESTAMP NULL,
    printed_at TIMESTAMP NULL,
    modified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Create request assignees table for tracking assignments
CREATE TABLE request_assignees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    required BOOLEAN DEFAULT TRUE,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_request_user (request_id, user_id)
);

-- Create request signatures table
CREATE TABLE request_signatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    user_id INT NOT NULL,
    signature_image VARCHAR(255) NOT NULL, -- Path to signature image
    decision ENUM('APPROVED', 'DECLINED') NOT NULL,
    decision_comment TEXT,
    signed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_request_user_signature (request_id, user_id)
);

-- Create request comments table
CREATE TABLE request_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    author_id INT NOT NULL,
    author_role ENUM('USER', 'ADMIN', 'SUPERADMIN') NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create notifications table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    request_id INT,
    type ENUM('NEW_REQUEST', 'REQUEST_ASSIGNED', 'REQUEST_UPDATED', 'COMMENT_ADDED', 'SIGNATURE_REQUIRED', 'REQUEST_VALIDATED', 'REQUEST_DECLINED') NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

-- Insert default departments
INSERT INTO departments (name, description) VALUES
('Production', 'Département de production'),
('Qualité', 'Département de contrôle qualité'),
('Technique', 'Département technique'),
('Commercial', 'Département commercial'),
('Finance', 'Département financier');

-- Insert default SUPERADMIN user (password: admin123)
INSERT INTO users (username, password, email, phone, role, is_active) VALUES
('superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin@plasteel.tn', '+216 12345678', 'SUPERADMIN', TRUE);

-- Insert default ADMIN user (password: admin123)
INSERT INTO users (username, password, email, phone, role, is_active) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@plasteel.tn', '+216 87654321', 'ADMIN', TRUE);

-- Insert sample department users (password: user123)
INSERT INTO users (username, password, email, phone, department_id, role, is_active) VALUES
('user_production', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'production@plasteel.tn', '+216 11111111', 1, 'USER', TRUE),
('user_qualite', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'qualite@plasteel.tn', '+216 22222222', 2, 'USER', TRUE),
('user_technique', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'technique@plasteel.tn', '+216 33333333', 3, 'USER', TRUE);

-- Create indexes for better performance
CREATE INDEX idx_requests_status ON requests(status);
CREATE INDEX idx_requests_assigned_to ON requests(assigned_to);
CREATE INDEX idx_requests_created_by ON requests(created_by);
CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read);
CREATE INDEX idx_request_signatures_request ON request_signatures(request_id);
CREATE INDEX idx_request_comments_request ON request_comments(request_id); 