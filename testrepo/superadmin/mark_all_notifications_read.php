<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Mark all notifications as read for this user
    $result = db_query("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$user_id]);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
