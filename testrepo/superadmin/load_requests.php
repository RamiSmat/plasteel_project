<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

$requests = get_user_requests($_SESSION['user_id'], 'SUPERADMIN');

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
        
        if ($request['status'] === 'DRAFT') {
            echo '<button class="btn btn-warning btn-sm" onclick="assignRequest(' . $request['id'] . ')" title="Assigner"><i class="bi bi-person-plus"></i></button>';
            echo '<button class="btn btn-danger btn-sm" onclick="deleteRequest(' . $request['id'] . ')" title="Supprimer"><i class="bi bi-trash"></i></button>';
        }
        
        if ($request['status'] === 'APPROVED') {
            echo '<button class="btn btn-success btn-sm" onclick="validateRequest(' . $request['id'] . ')" title="Valider"><i class="bi bi-check-circle"></i></button>';
        }
        
        if ($request['status'] === 'VALIDATED') {
            echo '<button class="btn btn-primary btn-sm" onclick="printRequest(' . $request['id'] . ')" title="Imprimer"><i class="bi bi-printer"></i></button>';
        }
        
        echo '</div>';
        echo '</td>';
        echo '</tr>';
    }
}
?> 