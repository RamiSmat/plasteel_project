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
$decision = $_POST['decision'];
$decision_comment = sanitize_input($_POST['decision_comment'] ?? '');
$signature = $_POST['signature'];

// Validate inputs
if (empty($request_id) || empty($decision) || empty($signature)) {
    $_SESSION['error_message'] = 'Tous les champs obligatoires doivent être remplis.';
    header('Location: ../templates/user_dashboard.php');
    exit();
}

if (!in_array($decision, ['APPROVED', 'DECLINED'])) {
    $_SESSION['error_message'] = 'Décision invalide.';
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

// Check if user has already signed this request
$existing_signature = db_fetch_one("SELECT id FROM request_signatures WHERE request_id = ? AND user_id = ?", [$request_id, $_SESSION['user_id']]);
if ($existing_signature) {
    $_SESSION['error_message'] = 'Vous avez déjà signé cette demande.';
    header('Location: ../templates/user_dashboard.php');
    exit();
}

// Save signature image
$signature_filename = 'signature_' . $request_id . '_' . $_SESSION['user_id'] . '_' . time() . '.png';
$signature_path = '../images/signatures/' . $signature_filename;

// Create signatures directory if it doesn't exist
if (!is_dir('../images/signatures/')) {
    mkdir('../images/signatures/', 0777, true);
}

// Convert base64 signature to image and save
$signature_data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signature));
if (file_put_contents($signature_path, $signature_data)) {
    // Add signature to database
    $result = add_request_signature($request_id, 'images/signatures/' . $signature_filename, $decision, $decision_comment);
    
    if ($result) {
        // Add comment about the decision
        $comment_text = "Demande " . strtolower($decision) . " par " . $_SESSION['username'];
        if (!empty($decision_comment)) {
            $comment_text .= " - Commentaire: " . $decision_comment;
        }
        add_request_comment($request_id, $comment_text);
        
        $_SESSION['success_message'] = 'Demande ' . strtolower($decision) . ' avec succès.';
    } else {
        $_SESSION['error_message'] = 'Erreur lors de l\'enregistrement de la signature.';
    }
} else {
    $_SESSION['error_message'] = 'Erreur lors de l\'enregistrement de la signature.';
}

header('Location: ../templates/user_dashboard.php');
exit();
?> 