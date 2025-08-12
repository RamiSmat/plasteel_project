<?php
// --- Fetch logged-in user's name for the navbar ---
$current_username = '';
$user_role = '';
if (isset($_SESSION['user_id'])) {
    $user = db_fetch_one("SELECT username, role FROM users WHERE id = ?", [$_SESSION['user_id']]);
    if ($user) {
        $current_username = ucfirst($user['username']);
        $user_role = $user['role'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plasteel Tunisie - Système d'Études de Faisabilité</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>

    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar">
        <div class="container-fluid">
            
            <!-- Logo and Brand Name -->
            <a class="navbar-brand" href="#">
                <img src="<?php echo BASE_URL; ?>images/logo.png" alt="Plasteel Logo" style="height: 40px;">
            </a>

            

            <!-- User Menu (on the right) -->
            <ul class="navbar-nav ms-auto">
                <!-- Navigation Menu -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="navbar-nav me-auto">
                    <?php if ($user_role === 'SUPERADMIN'): ?>
                        <a class="nav-link" href="<?php echo BASE_URL; ?>templates/superadmin_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Tableau de Bord
                        </a>
                    <?php elseif ($user_role === 'ADMIN'): ?>
                        <a class="nav-link" href="<?php echo BASE_URL; ?>templates/admin_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Tableau de Bord
                        </a>
                    <?php elseif ($user_role === 'USER'): ?>
                        <a class="nav-link" href="<?php echo BASE_URL; ?>templates/user_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Mes Demandes
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Notifications -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell"></i>
                            <?php 
                            $notification_count = get_unread_notification_count($_SESSION['user_id']);
                            if ($notification_count > 0): 
                            ?>
                                <span class="badge bg-danger"><?php echo $notification_count; ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" style="width: 300px;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li id="notificationsList">
                                <div class="dropdown-item text-muted">Chargement...</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="markAllAsRead()">
                                    <i class="bi bi-check-all"></i> Tout marquer comme lu
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- User Profile -->
                    <li class="nav-item dropdown user-dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <?php echo $current_username; ?>
                            <span class="badge bg-<?php echo $user_role === 'SUPERADMIN' ? 'danger' : ($user_role === 'ADMIN' ? 'warning' : 'info'); ?> ms-1">
                                <?php echo $user_role; ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            
                            <li>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>logout.php">
                                    <i class="bi bi-box-arrow-right"></i> Se déconnecter
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <?php echo htmlspecialchars($_SESSION['success_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

<script>
function loadNotifications() {
    const userRole = '<?php echo $user_role; ?>';
    let endpoint = '';
    
    switch(userRole) {
        case 'SUPERADMIN':
            endpoint = '../superadmin/load_notifications.php';
            break;
        case 'ADMIN':
            endpoint = '../admin/load_notifications.php';
            break;
        case 'USER':
            endpoint = '../user/load_notifications.php';
            break;
        default:
            endpoint = '../user/load_notifications.php';
    }
    
    fetch(endpoint)
        .then(response => response.text())
        .then(data => {
            document.getElementById('notificationsList').innerHTML = data;
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
            document.getElementById('notificationsList').innerHTML = '<div class="dropdown-item text-danger">Erreur de chargement</div>';
        });
}

function markAllAsRead() {
    const userRole = '<?php echo $user_role; ?>';
    let endpoint = '';
    
    switch(userRole) {
        case 'SUPERADMIN':
            endpoint = '../superadmin/mark_all_notifications_read.php';
            break;
        case 'ADMIN':
            endpoint = '../admin/mark_all_notifications_read.php';
            break;
        case 'USER':
            endpoint = '../user/mark_all_notifications_read.php';
            break;
        default:
            endpoint = '../user/mark_all_notifications_read.php';
    }
    
    fetch(endpoint, { method: 'POST' })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                // Hide notification badge
                const badge = document.querySelector('#notificationsDropdown .badge');
                if (badge) badge.style.display = 'none';
                
                // Reload notifications
                loadNotifications();
            }
        })
        .catch(error => {
            console.error('Error marking notifications as read:', error);
        });
}

// Load notifications when dropdown is shown
document.addEventListener('DOMContentLoaded', function() {
    const notificationsDropdown = document.getElementById('notificationsDropdown');
    if (notificationsDropdown) {
        notificationsDropdown.addEventListener('show.bs.dropdown', function() {
            loadNotifications();
        });
    }
});
</script>