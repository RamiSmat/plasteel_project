<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && isset($_POST['status'])) {
    $user_id = (int)$_POST['user_id'];
    $status = (int)$_POST['status'];
    
    // Prevent superadmin from deactivating themselves
    if ($user_id == $_SESSION['user_id']) {
        echo 'error';
        exit();
    }
    
    // Update user status
    $result = db_query("UPDATE users SET is_active = ? WHERE id = ?", [$status, $user_id]);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
