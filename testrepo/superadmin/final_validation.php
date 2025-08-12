<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'])) {
    die('Erreur de sécurité CSRF.');
}

$request_id = intval($_POST['request_id']);

if (empty($request_id)) {
    die('ID de demande manquant.');
}

// Check if request exists and is in PENDING_SUPERADMIN status
$request = db_fetch_one("SELECT * FROM requests WHERE id = ? AND status = 'PENDING_SUPERADMIN'", [$request_id]);
if (!$request) {
    die('Demande non trouvée ou ne nécessite pas de validation finale.');
}

// Check if all assigned users have approved
$all_assigned_users = db_fetch_all("SELECT user_id FROM request_assignees WHERE request_id = ?", [$request_id]);
$approved_users = db_fetch_all("SELECT user_id FROM request_signatures WHERE request_id = ? AND decision = 'APPROVED'", [$request_id]);

if (count($approved_users) !== count($all_assigned_users)) {
    die('Tous les départements n\'ont pas encore approuvé cette demande.');
}

// Perform final validation
$result = validate_request_final($request_id);

if ($result) {
    // Create notification for all users that the request has been finally validated
    create_notification_for_role('USER', $request_id, 'REQUEST_FINALLY_VALIDATED', 'Votre demande a été validée définitivement par le superadmin.');
    
    echo 'success';
} else {
    echo 'error';
}
?>
