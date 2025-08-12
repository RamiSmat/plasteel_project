<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    
    // Get user details
    $user = db_fetch_one("SELECT u.*, d.name as department_name 
                         FROM users u 
                         LEFT JOIN departments d ON u.department_id = d.id 
                         WHERE u.id = ?", [$user_id]);
    
    if ($user) {
        // Remove sensitive information
        unset($user['password']);
        unset($user['security_answer']);
        
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>
