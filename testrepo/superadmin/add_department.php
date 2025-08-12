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

$name = sanitize_input($_POST['name']);
$description = sanitize_input($_POST['description'] ?? '');

// Validate required fields
if (empty($name)) {
    $_SESSION['error_message'] = 'Le nom du département est obligatoire.';
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

// Check if department name already exists
$existing_dept = db_fetch_one("SELECT id FROM departments WHERE name = ?", [$name]);
if ($existing_dept) {
    $_SESSION['error_message'] = 'Un département avec ce nom existe déjà.';
    header('Location: ../templates/superadmin_dashboard.php');
    exit();
}

// Create the department
$result = db_query("INSERT INTO departments (name, description) VALUES (?, ?)", [$name, $description]);

if ($result) {
    $_SESSION['success_message'] = 'Département créé avec succès.';
} else {
    $_SESSION['error_message'] = 'Erreur lors de la création du département.';
}

header('Location: ../templates/superadmin_dashboard.php');
exit();
?> 