<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is admin
check_login('ADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notification_id'])) {
    $notification_id = (int)$_POST['notification_id'];
    $user_id = $_SESSION['user_id'];
    
    // Mark notification as read
    $result = mark_notification_read($notification_id);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
