<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in and is superadmin
check_login('SUPERADMIN');

$status = $_POST['status'] ?? '';
$department = $_POST['department'] ?? '';
$search = $_POST['search'] ?? '';

// Build the query
$sql = "SELECT r.*, u.username as created_by_name, u2.username as assigned_to_name, d.name as department_name 
        FROM requests r 
        LEFT JOIN users u ON r.created_by = u.id 
        LEFT JOIN users u2 ON r.assigned_to = u2.id 
        LEFT JOIN departments d ON u2.department_id = d.id 
        WHERE 1=1";

$params = [];

if (!empty($status)) {
    $sql .= " AND r.status = ?";
    $params[] = $status;
}

if (!empty($department)) {
    $sql .= " AND u2.department_id = ?";
    $params[] = $department;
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
        echo "<td>" . htmlspecialchars($request['assigned_to_name'] ?? 'Non assigné') . "</td>";
        echo "<td><span class='badge " . get_status_badge_class($request['status']) . "'>" . get_status_label($request['status']) . "</span></td>";
        echo "<td>" . format_date($request['created_at']) . "</td>";
        echo "<td>";
        echo "<button class='btn btn-sm btn-info' onclick='viewRequest(" . $request['id'] . ")'>Voir</button> ";
        echo "<button class='btn btn-sm btn-danger' onclick='deleteRequest(" . $request['id'] . ")'>Supprimer</button> ";
        
        // Show final validation button only when all users have approved
        if ($request['status'] === 'PENDING_SUPERADMIN') {
            echo "<button class='btn btn-sm btn-success' onclick='finalValidation(" . $request['id'] . ")'>Validation Finale</button> ";
        }
        
        echo "<button class='btn btn-sm btn-warning' onclick='assignRequest(" . $request['id'] . ")'>Assigner</button> ";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>Aucune demande trouvée</td></tr>";
}
?> 