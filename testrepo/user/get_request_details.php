<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in
check_login('USER');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    $user_id = $_SESSION['user_id'];
    
    // Get request details (only if assigned to this user via request_assignees)
    $request = db_fetch_one("SELECT r.*, u.username as created_by_name 
                            FROM requests r 
                            LEFT JOIN users u ON r.created_by = u.id 
                            JOIN request_assignees ra ON ra.request_id = r.id 
                            WHERE r.id = ? AND ra.user_id = ?", [$request_id, $user_id]);
    
    if ($request) {
        // Get comments
        $comments = get_request_comments($request_id);
        
        // Get signatures
        $signatures = get_request_signatures($request_id);
        
        // Get total assigned users count
        $total_assigned = db_fetch_one("SELECT COUNT(*) as count FROM request_assignees WHERE request_id = ?", [$request_id]);
        $request['total_assigned'] = $total_assigned ? $total_assigned['count'] : 0;
        
        $response = [
            'success' => true,
            'request' => $request,
            'comments' => $comments,
            'signatures' => $signatures
        ];
        
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Demande non trouvée ou non autorisée']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide']);
}
?>
