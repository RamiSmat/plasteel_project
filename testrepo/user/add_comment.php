<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('USER');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../templates/user_dashboard.php');
    exit();
}

if (!verify_csrf_token($_POST['csrf_token'])) {
    die('Erreur de sécurité CSRF.');
}

$request_id = intval($_POST['request_id']);
$comment = sanitize_input($_POST['comment'] ?? '');

// Validate inputs
if (empty($request_id) || empty($comment)) {
    $_SESSION['error_message'] = 'Tous les champs obligatoires doivent être remplis.';
    header('Location: ../templates/user_dashboard.php');
    exit();
}

// Check if request is assigned to this user via request_assignees table
$request = db_fetch_one("SELECT r.* FROM requests r 
                        INNER JOIN request_assignees ra ON r.id = ra.request_id 
                        WHERE r.id = ? AND ra.user_id = ?", [$request_id, $_SESSION['user_id']]);
if (!$request) {
    $_SESSION['error_message'] = 'Demande non trouvée ou non assignée à votre département.';
    header('Location: ../templates/user_dashboard.php');
    exit();
}

// Add comment to database
$result = add_request_comment($request_id, $comment);

if ($result) {
    $_SESSION['success_message'] = 'Commentaire ajouté avec succès.';
} else {
    $_SESSION['error_message'] = 'Erreur lors de l\'ajout du commentaire.';
}

header('Location: ../templates/user_dashboard.php');
exit();
?>
