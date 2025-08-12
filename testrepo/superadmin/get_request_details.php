<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    
    // Get request details
    $request = get_request_details($request_id);
    
    if ($request) {
        // Get comments
        $comments = get_request_comments($request_id);
        
        // Get signatures
        $signatures = get_request_signatures($request_id);
        
        $response = [
            'success' => true,
            'request' => $request,
            'comments' => $comments,
            'signatures' => $signatures
        ];
        
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Demande non trouvée']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>
