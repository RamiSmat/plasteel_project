<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['department_id'])) {
    $department_id = (int)$_POST['department_id'];
    
    // Get department details
    $department = db_fetch_one("SELECT * FROM departments WHERE id = ?", [$department_id]);
    
    if ($department) {
        // Count users in this department
        $user_count = db_fetch_one("SELECT COUNT(*) as count FROM users WHERE department_id = ?", [$department_id]);
        $user_count = $user_count ? $user_count['count'] : 0;
        
        echo json_encode([
            'success' => true, 
            'department' => $department, 
            'user_count' => $user_count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Département non trouvé']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>
