<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('ADMIN');

$requests = get_user_requests($_SESSION['user_id'], 'ADMIN');

if (empty($requests)) {
    echo '<tr><td colspan="7" class="text-center">Aucune demande trouvée.</td></tr>';
} else {
    foreach ($requests as $request) {
        $status_class = get_status_badge_class($request['status']);
        $status_label = get_status_label($request['status']);
        
        echo '<tr>';
        echo '<td>' . $request['id'] . '</td>';
        echo '<td>' . htmlspecialchars($request['project_name']) . '</td>';
        echo '<td>' . htmlspecialchars($request['client_name']) . '</td>';
        echo '<td>' . htmlspecialchars($request['department_name'] ?? 'Non assigné') . '</td>';
        echo '<td><span class="badge ' . $status_class . '">' . $status_label . '</span></td>';
        echo '<td>' . format_date($request['created_at']) . '</td>';
        echo '<td>';
        echo '<div class="btn-group" role="group">';
        echo '<button class="btn btn-info btn-sm" onclick="viewRequest(' . $request['id'] . ')" title="Voir"><i class="bi bi-eye"></i></button>';
        echo '<button class="btn btn-warning btn-sm" onclick="addComment(' . $request['id'] . ')" title="Ajouter Commentaire"><i class="bi bi-chat"></i></button>';
        echo '</div>';
        echo '</td>';
        echo '</tr>';
    }
}
?> 