<?php
include_once(__DIR__ . '/../config/database.php');

// Authentication functions
function login_user($username, $password) {
    $user = db_fetch_one("SELECT * FROM users WHERE username = ? AND is_active = 1", [$username]);
    
    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department_id'] = $user['department_id'];
        
        // Redirect based on role using absolute paths
        switch ($user['role']) {
            case 'SUPERADMIN':
                header('Location: ' . BASE_URL . 'templates/superadmin_dashboard.php');
                break;
            case 'ADMIN':
                header('Location: ' . BASE_URL . 'templates/admin_dashboard.php');
                break;
            case 'USER':
                header('Location: ' . BASE_URL . 'templates/user_dashboard.php');
                break;
            default:
                header('Location: ' . BASE_URL . 'templates/login.php');
        }
        exit();
    } else {
        return false;
    }
}

function signup_user($username, $password, $email, $phone, $department_id, $security_question, $security_answer) {
    // Check if username or email already exists
    $existing_user = db_fetch_one("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);
    if ($existing_user) {
        return false;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $result = db_query(
        "INSERT INTO users (username, password, email, phone, department_id, security_question, security_answer, role) 
         VALUES (?, ?, ?, ?, ?, ?, ?, 'USER')",
        [$username, $hashed_password, $email, $phone, $department_id, $security_question, $security_answer]
    );
    
    return $result ? true : false;
}

function check_login($required_role = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'templates/login.php');
        exit();
    }
    
    if ($required_role && $_SESSION['role'] !== $required_role) {
        // Check if user has higher privileges
        $role_hierarchy = ['USER' => 1, 'ADMIN' => 2, 'SUPERADMIN' => 3];
        $user_level = $role_hierarchy[$_SESSION['role']] ?? 0;
        $required_level = $role_hierarchy[$required_role] ?? 0;
        
        if ($user_level < $required_level) {
            header('Location: ' . BASE_URL . 'templates/login.php');
            exit();
        }
    }
}

function is_superadmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'SUPERADMIN';
}

function is_admin() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['ADMIN', 'SUPERADMIN']);
}

function is_user() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'USER';
}

// Request management functions
function create_request($data) {
    $sql = "INSERT INTO requests (project_name, client_name, part_number, annual_quantity, material_type, mold_type, machine_tonnage, created_by, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'DRAFT')";
    
    $result = db_query($sql, [
        $data['project_name'],
        $data['client_name'],
        $data['part_number'] ?? null,
        $data['annual_quantity'] ?? null,
        $data['material_type'] ?? null,
        $data['mold_type'] ?? null,
        $data['machine_tonnage'] ?? null,
        $_SESSION['user_id']
    ]);
    
    if ($result) {
        $request_id = db_last_insert_id();
        
        // New logic: Distribute to all department users by default
        distribute_request_to_all_departments($request_id);
        
        // Preserve optional manual assignment (legacy) if explicitly provided
        if (!empty($data['assigned_to'])) {
            assign_request_to_user($request_id, $data['assigned_to']);
        }
        
        return $request_id;
    }
    
    return false;
}

function distribute_request_to_all_departments(int $request_id): void {
    // Mark request status as ASSIGNED globally
    db_query("UPDATE requests SET status = 'ASSIGNED', assigned_at = NOW() WHERE id = ?", [$request_id]);

    // Get all department users (role USER)
    $departmentUsers = get_department_users();
    if (!$departmentUsers) {
        return;
    }

    foreach ($departmentUsers as $deptUser) {
        $userId = (int)$deptUser['id'];
        // Insert into assignees table if not exists
        db_query("INSERT IGNORE INTO request_assignees (request_id, user_id) VALUES (?, ?)", [$request_id, $userId]);
        // Create notification for each user
        create_notification($userId, $request_id, 'REQUEST_ASSIGNED', "Une nouvelle demande d'étude de faisabilité vous a été assignée.");
    }
}

function assign_request_to_user($request_id, $user_id) {
    // Update request assignment
    db_query("UPDATE requests SET assigned_to = ?, assigned_at = NOW(), status = 'ASSIGNED' WHERE id = ?", [$user_id, $request_id]);
    
    // Add to assignees table
    db_query("INSERT INTO request_assignees (request_id, user_id) VALUES (?, ?)", [$request_id, $user_id]);
    
    // Create notification
    create_notification($user_id, $request_id, 'REQUEST_ASSIGNED', 'Une nouvelle demande d\'étude de faisabilité vous a été assignée.');
}

function get_user_requests($user_id, $role) {
    if ($role === 'SUPERADMIN') {
        return db_fetch_all("SELECT r.*, u.username as created_by_name, d.name as department_name 
                            FROM requests r 
                            LEFT JOIN users u ON r.created_by = u.id 
                            LEFT JOIN users u2 ON r.assigned_to = u2.id 
                            LEFT JOIN departments d ON u2.department_id = d.id 
                            ORDER BY r.created_at DESC");
    } elseif ($role === 'ADMIN') {
        return db_fetch_all("SELECT r.*, u.username as created_by_name, d.name as department_name 
                            FROM requests r 
                            LEFT JOIN users u ON r.created_by = u.id 
                            LEFT JOIN users u2 ON r.assigned_to = u2.id 
                            LEFT JOIN departments d ON u2.department_id = d.id 
                            ORDER BY r.created_at DESC");
    } else {
        // USER: requests assigned via request_assignees
        return db_fetch_all("SELECT r.*, u.username as created_by_name 
                            FROM requests r 
                            JOIN request_assignees ra ON ra.request_id = r.id 
                            LEFT JOIN users u ON r.created_by = u.id 
                            WHERE ra.user_id = ? 
                            ORDER BY r.created_at DESC", [$user_id]);
    }
}

function get_request_details($request_id) {
    return db_fetch_one("SELECT r.*, u.username as created_by_name, u2.username as assigned_to_name, d.name as department_name 
                        FROM requests r 
                        LEFT JOIN users u ON r.created_by = u.id 
                        LEFT JOIN users u2 ON r.assigned_to = u2.id 
                        LEFT JOIN departments d ON u2.department_id = d.id 
                        WHERE r.id = ?", [$request_id]);
}

function add_request_comment($request_id, $comment) {
    return db_query("INSERT INTO request_comments (request_id, author_id, author_role, comment) VALUES (?, ?, ?, ?)", 
                   [$request_id, $_SESSION['user_id'], $_SESSION['role'], $comment]);
}

function get_request_comments($request_id) {
    return db_fetch_all("SELECT c.*, u.username, u.email 
                        FROM request_comments c 
                        LEFT JOIN users u ON c.author_id = u.id 
                        WHERE c.request_id = ? 
                        ORDER BY c.created_at ASC", [$request_id]);
}

function add_request_signature($request_id, $signature_image, $decision, $decision_comment = null) {
    $result = db_query("INSERT INTO request_signatures (request_id, user_id, signature_image, decision, decision_comment) 
                       VALUES (?, ?, ?, ?, ?)", 
                       [$request_id, $_SESSION['user_id'], $signature_image, $decision, $decision_comment]);
    
    if ($result) {
        if ($decision === 'DECLINED') {
            // If any user declines, immediately mark as DECLINED
            db_query("UPDATE requests SET status = 'DECLINED' WHERE id = ?", [$request_id]);
            create_notification_for_role('SUPERADMIN', $request_id, 'REQUEST_DECLINED', 'Une demande a été refusée par un département.');
        } else {
            // For APPROVED decisions, check if all assigned users have approved
            $all_assigned_users = db_fetch_all("SELECT user_id FROM request_assignees WHERE request_id = ?", [$request_id]);
            $approved_users = db_fetch_all("SELECT user_id FROM request_signatures WHERE request_id = ? AND decision = 'APPROVED'", [$request_id]);
            
            if (count($approved_users) === count($all_assigned_users)) {
                // All users have approved, change status to PENDING_SUPERADMIN
                db_query("UPDATE requests SET status = 'PENDING_SUPERADMIN' WHERE id = ?", [$request_id]);
                create_notification_for_role('SUPERADMIN', $request_id, 'ALL_USERS_APPROVED', 'Tous les départements ont approuvé cette demande. Validation finale requise.');
            } else {
                // Not all users have approved yet, keep status as ASSIGNED
                // Create notification for superadmin about partial approval
                create_notification_for_role('SUPERADMIN', $request_id, 'PARTIAL_APPROVAL', 'Un département a approuvé cette demande. En attente des autres départements.');
            }
        }
        
        return true;
    }
    
    return false;
}

function get_request_signatures($request_id) {
    return db_fetch_all("SELECT s.*, u.username, u.email, d.name as department_name 
                        FROM request_signatures s 
                        LEFT JOIN users u ON s.user_id = u.id 
                        LEFT JOIN departments d ON u.department_id = d.id 
                        WHERE s.request_id = ? 
                        ORDER BY s.signed_at ASC", [$request_id]);
}

function validate_request_final($request_id) {
    return db_query("UPDATE requests SET status = 'VALIDATED', validated_at = NOW() WHERE id = ?", [$request_id]);
}

function approve_request_final($request_id) {
    // Check if all assigned users have approved
    $all_assigned_users = db_fetch_all("SELECT user_id FROM request_assignees WHERE request_id = ?", [$request_id]);
    $approved_users = db_fetch_all("SELECT user_id FROM request_signatures WHERE request_id = ? AND decision = 'APPROVED'", [$request_id]);
    
    if (count($approved_users) === count($all_assigned_users)) {
        // All users approved, mark as APPROVED (ready for superadmin final validation)
        return db_query("UPDATE requests SET status = 'APPROVED', approved_at = NOW() WHERE id = ?", [$request_id]);
    }
    
    return false;
}

function mark_request_printed($request_id) {
    return db_query("UPDATE requests SET status = 'PRINTED', printed_at = NOW() WHERE id = ?", [$request_id]);
}

// User management functions
function get_all_users() {
    return db_fetch_all("SELECT u.*, d.name as department_name 
                        FROM users u 
                        LEFT JOIN departments d ON u.department_id = d.id 
                        ORDER BY u.created_at DESC");
}

function get_department_users() {
    return db_fetch_all("SELECT u.*, d.name as department_name 
                        FROM users u 
                        LEFT JOIN departments d ON u.department_id = d.id 
                        WHERE u.role = 'USER' 
                        ORDER BY d.name, u.username");
}

function get_departments() {
    return db_fetch_all("SELECT * FROM departments ORDER BY name");
}

function create_user($data) {
    $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
    
    return db_query("INSERT INTO users (username, password, email, phone, department_id, role, security_question, security_answer) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 
                    [$data['username'], $hashed_password, $data['email'], $data['phone'], 
                     $data['department_id'], $data['role'], $data['security_question'], $data['security_answer']]);
}

function update_user($user_id, $data) {
    $sql = "UPDATE users SET username = ?, email = ?, phone = ?, department_id = ?, role = ?, is_active = ?";
    $params = [$data['username'], $data['email'], $data['phone'], $data['department_id'], $data['role'], $data['is_active']];
    
    // Update password if provided
    if (!empty($data['password'])) {
        $sql .= ", password = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    $sql .= " WHERE id = ?";
    $params[] = $user_id;
    
    return db_query($sql, $params);
}

function delete_user($user_id) {
    return db_query("DELETE FROM users WHERE id = ?", [$user_id]);
}

// Notification functions
function create_notification($user_id, $request_id, $type, $message) {
    return db_query("INSERT INTO notifications (user_id, request_id, type, message) VALUES (?, ?, ?, ?)", 
                   [$user_id, $request_id, $type, $message]);
}

function create_notification_for_role($role, $request_id, $type, $message) {
    $users = db_fetch_all("SELECT id FROM users WHERE role = ?", [$role]);
    foreach ($users as $user) {
        create_notification($user['id'], $request_id, $type, $message);
    }
}

function get_user_notifications($user_id, $limit = 10) {
    return db_fetch_all("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?", [$user_id, $limit]);
}

function mark_notification_read($notification_id) {
    return db_query("UPDATE notifications SET is_read = 1 WHERE id = ?", [$notification_id]);
}

function get_unread_notification_count($user_id) {
    $result = db_fetch_one("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0", [$user_id]);
    return $result ? $result['count'] : 0;
}

// Utility functions
function format_date($date) {
    return date('d/m/Y H:i', strtotime($date));
}

function get_status_badge_class($status) {
    $classes = [
        'DRAFT' => 'bg-secondary',
        'ASSIGNED' => 'bg-info',
        'IN_REVIEW' => 'bg-warning',
        'APPROVED' => 'bg-success',
        'DECLINED' => 'bg-danger',
        'VALIDATED' => 'bg-primary',
        'PRINTED' => 'bg-dark'
    ];
    return $classes[$status] ?? 'bg-secondary';
}

function get_status_label($status) {
    $labels = [
        'DRAFT' => 'Brouillon',
        'ASSIGNED' => 'Assigné',
        'IN_REVIEW' => 'En cours de révision',
        'APPROVED' => 'Approuvé',
        'DECLINED' => 'Refusé',
        'VALIDATED' => 'Validé',
        'PRINTED' => 'Imprimé'
    ];
    return $labels[$status] ?? $status;
}

function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Safe display helper functions for profile.php
function safe_display($value, $default = 'Non renseigné') {
    return !empty($value) ? htmlspecialchars($value) : $default;
}

function safe_format_date($date) {
    if (empty($date) || $date === '0000-00-00 00:00:00') {
        return 'Non renseigné';
    }
    return format_date($date);
}
?>