<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('USER');

$requests = get_user_requests($_SESSION['user_id'], 'USER');

if (empty($requests)) {
    echo '<tr><td colspan="6" class="text-center">Aucune demande assignée.</td></tr>';
} else {
    foreach ($requests as $request) {
        $status_class = get_status_badge_class($request['status']);
        $status_label = get_status_label($request['status']);
        
        echo '<tr>';
        echo '<td>' . $request['id'] . '</td>';
        echo '<td>' . htmlspecialchars($request['project_name']) . '</td>';
        echo '<td>' . htmlspecialchars($request['client_name']) . '</td>';
        echo '<td><span class="badge ' . $status_class . '">' . $status_label . '</span></td>';
        echo '<td>' . format_date($request['assigned_at'] ?? $request['created_at']) . '</td>';
        echo '<td>';
        echo '<div class="btn-group" role="group">';
        echo '<button class="btn btn-info btn-sm" onclick="viewRequest(' . $request['id'] . ')" title="Voir"><i class="bi bi-eye"></i></button>';
        echo '<button class="btn btn-warning btn-sm" onclick="addComment(' . $request['id'] . ')" title="Ajouter Commentaire"><i class="bi bi-chat"></i></button>';
        
        // Check if user has already signed this request
        $user_signature = db_fetch_one("SELECT id FROM request_signatures WHERE request_id = ? AND user_id = ?", [$request['id'], $_SESSION['user_id']]);
        
        // Only show sign button if request is assigned/in review AND user hasn't signed yet
        if (in_array($request['status'], ['ASSIGNED', 'IN_REVIEW']) && !$user_signature) {
            echo '<button class="btn btn-success btn-sm" onclick="signRequest(' . $request['id'] . ')" title="Signer et Valider"><i class="bi bi-pen"></i></button>';
        } elseif ($user_signature) {
            echo '<button class="btn btn-secondary btn-sm" disabled title="Déjà signé"><i class="bi bi-check-circle"></i></button>';
        }
        
        echo '</div>';
        echo '</td>';
        echo '</tr>';
    }
}
?> 