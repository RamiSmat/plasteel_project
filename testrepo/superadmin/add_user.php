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
    'username' => sanitize_input($_POST['username']),
    'password' => $_POST['password'],
    'email' => sanitize_input($_POST['email']),
    'phone' => sanitize_input($_POST['phone'] ?? ''),
    'department_id' => !empty($_POST['department_id']) ? intval($_POST['department_id']) : null,
    'role' => sanitize_input($_POST['role']),
    'security_question' => sanitize_input($_POST['security_question'] ?? ''),
    'security_answer' => sanitize_input($_POST['security_answer'] ?? ''),
    'is_active' => 1
];

// Validate required fields
if (empty($data['username']) || empty($data['password']) || empty($data['email']) || empty($data['role'])) {
    $_SESSION['error_message'] = 'Tous les champs obligatoires doivent être remplis.';
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

// Validate email format
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = 'Format d\'email invalide.';
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

// Validate role
if (!in_array($data['role'], ['USER', 'ADMIN', 'SUPERADMIN'])) {
    $_SESSION['error_message'] = 'Rôle invalide.';
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

// Create the user
$result = create_user($data);

if ($result) {
    $_SESSION['success_message'] = 'Utilisateur créé avec succès.';
} else {
    $_SESSION['error_message'] = 'Erreur lors de la création de l\'utilisateur. L\'utilisateur ou l\'email existe peut-être déjà.';
}

header('Location: ../templates/superadmin_dashboard.php');
exit();
?> 