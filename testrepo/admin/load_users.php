<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('ADMIN');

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
        echo '<td>' . format_date($user['created_at']) . '</td>';
        echo '</tr>';
    }
}
?> 