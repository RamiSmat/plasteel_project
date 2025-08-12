<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('ADMIN');

$notifications = get_user_notifications($_SESSION['user_id'], 20);

if (empty($notifications)) {
    echo '<div class="alert alert-info">Aucune notification.</div>';
} else {
    echo '<div class="list-group">';
    foreach ($notifications as $notification) {
        $read_class = $notification['is_read'] ? '' : 'list-group-item-warning';
        $icon_class = '';
        
        switch ($notification['type']) {
            case 'NEW_REQUEST':
                $icon_class = 'bi-plus-circle text-primary';
                break;
            case 'REQUEST_ASSIGNED':
                $icon_class = 'bi-person-plus text-info';
                break;
            case 'REQUEST_UPDATED':
                $icon_class = 'bi-arrow-clockwise text-warning';
                break;
            case 'COMMENT_ADDED':
                $icon_class = 'bi-chat text-success';
                break;
            case 'SIGNATURE_REQUIRED':
                $icon_class = 'bi-pen text-danger';
                break;
            case 'REQUEST_VALIDATED':
                $icon_class = 'bi-check-circle text-success';
                break;
            case 'REQUEST_DECLINED':
                $icon_class = 'bi-x-circle text-danger';
                break;
            default:
                $icon_class = 'bi-bell text-secondary';
        }
        
        echo '<div class="list-group-item ' . $read_class . ' d-flex justify-content-between align-items-start" data-notification-id="' . $notification['id'] . '">';
        echo '<div class="ms-2 me-auto">';
        echo '<div class="fw-bold"><i class="bi ' . $icon_class . '"></i> ' . htmlspecialchars($notification['message']) . '</div>';
        echo '<small class="text-muted">' . format_date($notification['created_at']) . '</small>';
        if ($notification['request_id']) {
            echo '<br><small><a href="#" onclick="viewRequest(' . $notification['request_id'] . ')" class="text-decoration-none">Voir la demande</a></small>';
        }
        echo '</div>';
        if (!$notification['is_read']) {
            echo '<button class="btn btn-sm btn-outline-secondary" onclick="markAsRead(' . $notification['id'] . ')">Marquer comme lu</button>';
        }
        echo '</div>';
    }
    echo '</div>';
}
?>

<script>
function markAsRead(notificationId) {
    fetch('../admin/mark_notification_read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `notification_id=${notificationId}`
    })
    .then(response => response.text())
    .then(data => {
        if (data === 'success') {
            // Update the notification count
            const badge = document.getElementById('notificationBadge');
            const currentCount = parseInt(badge.textContent);
            if (currentCount > 0) {
                badge.textContent = currentCount - 1;
                if (currentCount - 1 === 0) {
                    badge.style.display = 'none';
                }
            }
            
            // Remove the warning class from the notification
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.classList.remove('list-group-item-warning');
                const markButton = notificationElement.querySelector('button');
                if (markButton) {
                    markButton.remove();
                }
            }
        }
    });
}
</script> 