<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id']) && isset($_POST['user_id'])) {
    $request_id = (int)$_POST['request_id'];
    $user_id = (int)$_POST['user_id'];
    
    // Assign request to user
    $result = assign_request_to_user($request_id, $user_id);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
