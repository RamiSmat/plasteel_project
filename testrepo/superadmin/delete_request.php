<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    
    // Delete request and all related data
    $result = db_query("DELETE FROM requests WHERE id = ?", [$request_id]);
    
    if ($result) {
        echo 'success';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
