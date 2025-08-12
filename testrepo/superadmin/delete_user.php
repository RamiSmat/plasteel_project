<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    
    // Prevent superadmin from deleting themselves
    if ($user_id == $_SESSION['user_id']) {
        echo 'error';
        exit();
    }
    
    // Check if user has any associated requests
    $requests = db_fetch_one("SELECT COUNT(*) as count FROM requests WHERE created_by = ? OR assigned_to = ?", [$user_id, $user_id]);
    
    if ($requests && $requests['count'] > 0) {
        echo 'error';
        exit();
    }
    
    // Delete user
    $result = db_query("DELETE FROM users WHERE id = ?", [$user_id]);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
