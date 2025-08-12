<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

$user_id = $_SESSION['user_id'];
$notifications = get_user_notifications($user_id, 10);

if ($notifications) {
    foreach ($notifications as $notification) {
        $isRead = $notification['is_read'] ? '' : 'fw-bold';
        echo "<div class='dropdown-item $isRead' onclick='markNotificationAsRead(" . $notification['id'] . ")'>";
        echo "<small class='text-muted'>" . format_date($notification['created_at']) . "</small><br>";
        echo htmlspecialchars($notification['message']);
        echo "</div>";
    }
} else {
    echo "<div class='dropdown-item text-muted'>Aucune notification</div>";
}
?>
