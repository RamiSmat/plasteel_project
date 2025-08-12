<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in
check_login('USER');

$status = $_POST['status'] ?? '';
$search = $_POST['search'] ?? '';

// Build the query for user's assigned requests via request_assignees
$sql = "SELECT r.*, u.username as created_by_name 
        FROM requests r 
        JOIN request_assignees ra ON ra.request_id = r.id
        LEFT JOIN users u ON r.created_by = u.id 
        WHERE ra.user_id = ?";

$params = [$_SESSION['user_id']];

if (!empty($status)) {
    $sql .= " AND r.status = ?";
    $params[] = $status;
}

if (!empty($search)) {
    $sql .= " AND (r.project_name LIKE ? OR r.client_name LIKE ? OR r.part_number LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= " ORDER BY r.created_at DESC";

$requests = db_fetch_all($sql, $params);

if ($requests) {
    foreach ($requests as $request) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($request['project_name']) . "</td>";
        echo "<td>" . htmlspecialchars($request['client_name']) . "</td>";
        echo "<td><span class='badge " . get_status_badge_class($request['status']) . "'>" . get_status_label($request['status']) . "</span></td>";
        echo "<td>" . format_date($request['created_at']) . "</td>";
        echo "<td>";
        echo "<button class='btn btn-sm btn-info' onclick='viewRequest(" . $request['id'] . ")'>Voir</button> ";
        if ($request['status'] === 'ASSIGNED' || $request['status'] === 'IN_REVIEW') {
            echo "<button class='btn btn-sm btn-success' onclick='signRequest(" . $request['id'] . ")'>Signer</button> ";
        }
        echo "<button class='btn btn-sm btn-warning' onclick='addComment(" . $request['id'] . ")'>Commenter</button> ";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>Aucune demande trouvée</td></tr>";
}
?>
