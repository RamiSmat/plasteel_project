<?php
// Database setup script for Plasteel Tunisie
echo "<h1>Configuration de la Base de Données - Plasteel Tunisie</h1>";

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'plasteel_db';

try {
    // Connect to MySQL without specifying database
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✅ Connexion à MySQL réussie<br>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
    echo "✅ Base de données '$db_name' créée/vérifiée<br>";
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✅ Connexion à la base de données '$db_name' réussie<br>";
    
    // Drop existing tables if they exist
    $pdo->exec("DROP TABLE IF EXISTS request_signatures");
    $pdo->exec("DROP TABLE IF EXISTS request_comments");
    $pdo->exec("DROP TABLE IF EXISTS request_assignees");
    $pdo->exec("DROP TABLE IF EXISTS requests");
    $pdo->exec("DROP TABLE IF EXISTS notifications");
    $pdo->exec("DROP TABLE IF EXISTS users");
    $pdo->exec("DROP TABLE IF EXISTS departments");
    
    echo "✅ Tables existantes supprimées<br>";
    
    // Create departments table
    $pdo->exec("CREATE TABLE departments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✅ Table 'departments' créée<br>";
    
    // Create users table
    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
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
    )");
    echo "✅ Table 'users' créée<br>";
    
    // Create requests table
    $pdo->exec("CREATE TABLE requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        project_name VARCHAR(255) NOT NULL,
        client_name VARCHAR(255) NOT NULL,
        part_number VARCHAR(100),
        annual_quantity VARCHAR(100),
        material_type VARCHAR(100),
        mold_type VARCHAR(100),
        machine_tonnage VARCHAR(100),
        created_by INT NOT NULL,
        assigned_to INT,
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
    )");
    echo "✅ Table 'requests' créée<br>";
    
    // Create request assignees table
    $pdo->exec("CREATE TABLE request_assignees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        request_id INT NOT NULL,
        user_id INT NOT NULL,
        required BOOLEAN DEFAULT TRUE,
        assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_request_user (request_id, user_id)
    )");
    echo "✅ Table 'request_assignees' créée<br>";
    
    // Create request signatures table
    $pdo->exec("CREATE TABLE request_signatures (
        id INT AUTO_INCREMENT PRIMARY KEY,
        request_id INT NOT NULL,
        user_id INT NOT NULL,
        signature_image VARCHAR(255) NOT NULL,
        decision ENUM('APPROVED', 'DECLINED') NOT NULL,
        decision_comment TEXT,
        signed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_request_user_signature (request_id, user_id)
    )");
    echo "✅ Table 'request_signatures' créée<br>";
    
    // Create request comments table
    $pdo->exec("CREATE TABLE request_comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        request_id INT NOT NULL,
        author_id INT NOT NULL,
        author_role ENUM('USER', 'ADMIN', 'SUPERADMIN') NOT NULL,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
        FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "✅ Table 'request_comments' créée<br>";
    
    // Create notifications table
    $pdo->exec("CREATE TABLE notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        request_id INT,
        type ENUM('NEW_REQUEST', 'REQUEST_ASSIGNED', 'REQUEST_UPDATED', 'COMMENT_ADDED', 'SIGNATURE_REQUIRED', 'REQUEST_VALIDATED', 'REQUEST_DECLINED') NOT NULL,
        message TEXT NOT NULL,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
    )");
    echo "✅ Table 'notifications' créée<br>";
    
    // Insert default departments
    $pdo->exec("INSERT INTO departments (name, description) VALUES
        ('Production', 'Département de production'),
        ('Qualité', 'Département de contrôle qualité'),
        ('Technique', 'Département technique'),
        ('Commercial', 'Département commercial'),
        ('Finance', 'Département financier')");
    echo "✅ Départements par défaut insérés<br>";
    
    // Insert default users (password: admin123 for all)
    $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (username, password, email, phone, role, is_active) VALUES
        ('superadmin', '$hashed_password', 'superadmin@plasteel.tn', '+216 12345678', 'SUPERADMIN', TRUE)");
    echo "✅ Super admin créé<br>";
    
    $pdo->exec("INSERT INTO users (username, password, email, phone, role, is_active) VALUES
        ('admin', '$hashed_password', 'admin@plasteel.tn', '+216 87654321', 'ADMIN', TRUE)");
    echo "✅ Admin créé<br>";
    
    // Insert department users (password: user123 for all)
    $user_password = password_hash('user123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (username, password, email, phone, department_id, role, is_active) VALUES
        ('user_production', '$user_password', 'production@plasteel.tn', '+216 11111111', 1, 'USER', TRUE),
        ('user_qualite', '$user_password', 'qualite@plasteel.tn', '+216 22222222', 2, 'USER', TRUE),
        ('user_technique', '$user_password', 'technique@plasteel.tn', '+216 33333333', 3, 'USER', TRUE)");
    echo "✅ Utilisateurs de département créés<br>";
    
    // Create indexes
    $pdo->exec("CREATE INDEX idx_requests_status ON requests(status)");
    $pdo->exec("CREATE INDEX idx_requests_assigned_to ON requests(assigned_to)");
    $pdo->exec("CREATE INDEX idx_requests_created_by ON requests(created_by)");
    $pdo->exec("CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read)");
    $pdo->exec("CREATE INDEX idx_request_signatures_request ON request_signatures(request_id)");
    $pdo->exec("CREATE INDEX idx_request_comments_request ON request_comments(request_id)");
    echo "✅ Index créés<br>";
    
    echo "<h2>✅ Configuration terminée avec succès!</h2>";
    echo "<p>Vous pouvez maintenant accéder à l'application avec les comptes suivants:</p>";
    echo "<ul>";
    echo "<li><strong>Super Admin:</strong> superadmin / admin123</li>";
    echo "<li><strong>Admin:</strong> admin / admin123</li>";
    echo "<li><strong>Utilisateur Production:</strong> user_production / user123</li>";
    echo "<li><strong>Utilisateur Qualité:</strong> user_qualite / user123</li>";
    echo "<li><strong>Utilisateur Technique:</strong> user_technique / user123</li>";
    echo "</ul>";
    echo "<p><a href='templates/login.php'>Accéder à l'application</a></p>";
    
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?> 