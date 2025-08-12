<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

$users = get_all_users();

if (empty($users)) {
    echo '<tr><td colspan="7" class="text-center">Aucun utilisateur trouvé.</td></tr>';
} else {
    foreach ($users as $user) {
        $status_class = $user['is_active'] ? 'text-success' : 'text-danger';
        $status_text = $user['is_active'] ? 'Actif' : 'Inactif';
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars($user['username']) . '</td>';
        echo '<td>' . htmlspecialchars($user['email']) . '</td>';
        echo '<td>' . htmlspecialchars($user['phone'] ?? '-') . '</td>';
        echo '<td>' . htmlspecialchars($user['department_name'] ?? '-') . '</td>';
        echo '<td><span class="badge bg-' . ($user['role'] === 'SUPERADMIN' ? 'danger' : ($user['role'] === 'ADMIN' ? 'warning' : 'info')) . '">' . $user['role'] . '</span></td>';
        echo '<td><span class="' . $status_class . '">' . $status_text . '</span></td>';
        echo '<td>';
        echo '<div class="btn-group" role="group">';
        echo '<button class="btn btn-info btn-sm" onclick="viewUser(' . $user['id'] . ')" title="Voir"><i class="bi bi-eye"></i></button>';
        echo '<button class="btn btn-warning btn-sm" onclick="editUser(' . $user['id'] . ')" title="Modifier"><i class="bi bi-pencil"></i></button>';
        
        if ($user['id'] != $_SESSION['user_id']) { // Don't allow self-deletion
            if ($user['is_active']) {
                echo '<button class="btn btn-secondary btn-sm" onclick="toggleUserStatus(' . $user['id'] . ', 0)" title="Désactiver"><i class="bi bi-person-x"></i></button>';
            } else {
                echo '<button class="btn btn-success btn-sm" onclick="toggleUserStatus(' . $user['id'] . ', 1)" title="Activer"><i class="bi bi-person-check"></i></button>';
            }
            echo '<button class="btn btn-danger btn-sm" onclick="deleteUser(' . $user['id'] . ')" title="Supprimer"><i class="bi bi-trash"></i></button>';
        }
        
        echo '</div>';
        echo '</td>';
        echo '</tr>';
    }
}
?> 