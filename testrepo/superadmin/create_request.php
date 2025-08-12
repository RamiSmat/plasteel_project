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

$data = [
    'project_name' => sanitize_input($_POST['project_name']),
    'client_name' => sanitize_input($_POST['client_name']),
    'part_number' => sanitize_input($_POST['part_number'] ?? ''),
    'annual_quantity' => sanitize_input($_POST['annual_quantity'] ?? ''),
    'material_type' => sanitize_input($_POST['material_type'] ?? ''),
    'mold_type' => sanitize_input($_POST['mold_type'] ?? ''),
    'machine_tonnage' => sanitize_input($_POST['machine_tonnage'] ?? ''),
    // No more single assignment on creation
    'assigned_to' => null,
    'admin_comments' => sanitize_input($_POST['admin_comments'] ?? '')
];

// Create the request (will distribute to all departments inside)
$request_id = create_request($data);

if ($request_id) {
    // Add admin comments if provided
    if (!empty($data['admin_comments'])) {
        add_request_comment($request_id, $data['admin_comments']);
    }
    
    // Create notification for admin users
    create_notification_for_role('ADMIN', $request_id, 'NEW_REQUEST', "Une nouvelle demande d'étude de faisabilité a été créée.");
    
    $_SESSION['success_message'] = 'Demande créée et envoyée à tous les départements.';
} else {
    $_SESSION['error_message'] = 'Erreur lors de la création de la demande.';
}

header('Location: ../templates/superadmin_dashboard.php');
exit();
?> 