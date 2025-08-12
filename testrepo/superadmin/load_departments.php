<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

$departments = get_departments();

if (empty($departments)) {
    echo '<tr><td colspan="4" class="text-center">Aucun département trouvé.</td></tr>';
} else {
    foreach ($departments as $dept) {
        // Count users in this department
        $user_count = db_fetch_one("SELECT COUNT(*) as count FROM users WHERE department_id = ?", [$dept['id']]);
        $user_count = $user_count ? $user_count['count'] : 0;
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars($dept['name']) . '</td>';
        echo '<td>' . htmlspecialchars($dept['description'] ?? '-') . '</td>';
        echo '<td><span class="badge bg-info">' . $user_count . ' utilisateur(s)</span></td>';
        echo '<td>';
        echo '<div class="btn-group" role="group">';
        echo '<button class="btn btn-info btn-sm" onclick="viewDepartment(' . $dept['id'] . ')" title="Voir"><i class="bi bi-eye"></i></button>';
        echo '<button class="btn btn-warning btn-sm" onclick="editDepartment(' . $dept['id'] . ')" title="Modifier"><i class="bi bi-pencil"></i></button>';
        
        // Only allow deletion if no users are assigned to this department
        if ($user_count == 0) {
            echo '<button class="btn btn-danger btn-sm" onclick="deleteDepartment(' . $dept['id'] . ')" title="Supprimer"><i class="bi bi-trash"></i></button>';
        } else {
            echo '<button class="btn btn-danger btn-sm" disabled title="Impossible de supprimer - utilisateurs assignés"><i class="bi bi-trash"></i></button>';
        }
        
        echo '</div>';
        echo '</td>';
        echo '</tr>';
    }
}
?> 