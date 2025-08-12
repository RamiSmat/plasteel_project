<?php
// Comprehensive test script to verify all fixes
echo "<h1>Test Complet des Corrections Appliquées</h1>";
echo "<h2>Plasteel Tunisie - Système de Gestion des Demandes</h2>";

define('BASE_URL', 'http://localhost/testrepo/');

try {
    // Test 1: Include core files
    echo "<h3>1. Test des Fichiers de Base</h3>";
    if (file_exists('config/database.php')) {
        echo "✅ config/database.php existe<br>";
    } else {
        echo "❌ config/database.php manquant<br>";
    }
    
    if (file_exists('includes/functions.php')) {
        echo "✅ includes/functions.php existe<br>";
    } else {
        echo "❌ includes/functions.php manquant<br>";
    }
    
    if (file_exists('includes/session.php')) {
        echo "✅ includes/session.php existe<br>";
    } else {
        echo "❌ includes/session.php manquant<br>";
    }
    
    // Test 2: Include and test database connection
    echo "<h3>2. Test de la Connexion Base de Données</h3>";
    include_once('config/database.php');
    include_once('includes/functions.php');
    
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo "✅ Connexion à la base de données réussie<br>";
    } catch (Exception $e) {
        echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
    }
    
    // Test 3: Test des fichiers de templates
    echo "<h3>3. Test des Fichiers de Templates</h3>";
    $template_files = [
        'templates/login.php',
        'templates/signup.php',
        'templates/superadmin_dashboard.php',
        'templates/admin_dashboard.php',
        'templates/user_dashboard.php',
        'templates/header.php',
        'templates/footer.php',
        'templates/profile.php',
        'templates/notification_system.php',
        'templates/request_details_modal.php'
    ];
    
    foreach ($template_files as $file) {
        if (file_exists($file)) {
            echo "✅ $file existe<br>";
        } else {
            echo "❌ $file manquant<br>";
        }
    }
    
    // Test 4: Test des fichiers superadmin
    echo "<h3>4. Test des Fichiers Superadmin</h3>";
    $superadmin_files = [
        'superadmin/get_user.php',
        'superadmin/toggle_user_status.php',
        'superadmin/delete_user.php',
        'superadmin/edit_user.php',
        'superadmin/delete_request.php',
        'superadmin/assign_request.php',
        'superadmin/get_request_details.php',
        'superadmin/load_notifications.php',
        'superadmin/mark_all_notifications_read.php',
        'superadmin/filter_requests.php',
        'superadmin/get_department.php',
        'superadmin/edit_department.php',
        'superadmin/delete_department.php'
    ];
    
    foreach ($superadmin_files as $file) {
        if (file_exists($file)) {
            echo "✅ $file existe<br>";
        } else {
            echo "❌ $file manquant<br>";
        }
    }
    
    // Test 5: Test des fichiers admin
    echo "<h3>5. Test des Fichiers Admin</h3>";
    $admin_files = [
        'admin/get_request_details.php',
        'admin/filter_requests.php',
        'admin/load_notifications.php',
        'admin/mark_all_notifications_read.php',
        'admin/mark_notification_read.php'
    ];
    
    foreach ($admin_files as $file) {
        if (file_exists($file)) {
            echo "✅ $file existe<br>";
        } else {
            echo "❌ $file manquant<br>";
        }
    }
    
    // Test 6: Test des fichiers user
    echo "<h3>6. Test des Fichiers User</h3>";
    $user_files = [
        'user/get_request_details.php',
        'user/filter_requests.php',
        'user/load_notifications.php',
        'user/mark_all_notifications_read.php',
        'user/sign_request.php'
    ];
    
    foreach ($user_files as $file) {
        if (file_exists($file)) {
            echo "✅ $file existe<br>";
        } else {
            echo "❌ $file manquant<br>";
        }
    }
    
    // Test 7: Test des fichiers de support
    echo "<h3>7. Test des Fichiers de Support</h3>";
    $support_files = [
        'print_request_details.php',
        'css/bootstrap.min.css',
        'js/bootstrap.bundle.min.js'
    ];
    
    foreach ($support_files as $file) {
        if (file_exists($file)) {
            echo "✅ $file existe<br>";
        } else {
            echo "❌ $file manquant<br>";
        }
    }
    
    // Test 8: Vérification des fonctions JavaScript
    echo "<h3>8. Vérification des Fonctions JavaScript</h3>";
    $superadmin_dashboard = file_get_contents('templates/superadmin_dashboard.php');
    
    $js_functions = [
        'viewUser', 'editUser', 'toggleUserStatus', 'deleteUser',
        'viewRequest', 'deleteRequest', 'assignRequest', 'printRequest',
        'viewDepartment', 'editDepartment', 'deleteDepartment',
        'filterRequests', 'clearFilters', 'refreshRequests'
    ];
    
    foreach ($js_functions as $func) {
        if (strpos($superadmin_dashboard, "function $func") !== false) {
            echo "✅ function $func() définie<br>";
        } else {
            echo "❌ function $func() manquante<br>";
        }
    }
    
    // Test 9: Vérification des modals
    echo "<h3>9. Vérification des Modals</h3>";
    $modals = [
        'requestDetailsModal', 'userDetailsModal', 'addUserModal',
        'addDepartmentModal', 'departmentDetailsModal', 'assignRequestModal'
    ];
    
    foreach ($modals as $modal) {
        if (strpos($superadmin_dashboard, "id=\"$modal\"") !== false) {
            echo "✅ Modal $modal existe<br>";
        } else {
            echo "❌ Modal $modal manquant<br>";
        }
    }
    
    // Test 10: Vérification du système de notifications
    echo "<h3>10. Vérification du Système de Notifications</h3>";
    $notification_system = file_get_contents('templates/notification_system.php');
    
    $notification_classes = [
        'NotificationSystem', 'ConfirmationSystem'
    ];
    
    foreach ($notification_classes as $class) {
        if (strpos($notification_system, "class $class") !== false) {
            echo "✅ Classe $class définie<br>";
        } else {
            echo "❌ Classe $class manquante<br>";
        }
    }
    
    // Test 11: Vérification des remplacements alert/confirm
    echo "<h3>11. Vérification des Remplacements alert/confirm</h3>";
    
    if (strpos($superadmin_dashboard, 'alert(') === false) {
        echo "✅ Aucun appel alert() dans superadmin_dashboard.php<br>";
    } else {
        echo "❌ Appels alert() encore présents dans superadmin_dashboard.php<br>";
    }
    
    if (strpos($superadmin_dashboard, 'confirm(') === false) {
        echo "✅ Aucun appel confirm() dans superadmin_dashboard.php<br>";
    } else {
        echo "❌ Appels confirm() encore présents dans superadmin_dashboard.php<br>";
    }
    
    if (strpos($superadmin_dashboard, 'prompt(') === false) {
        echo "✅ Aucun appel prompt() dans superadmin_dashboard.php<br>";
    } else {
        echo "❌ Appels prompt() encore présents dans superadmin_dashboard.php<br>";
    }
    
    // Test 12: Vérification des chemins d'images de signature
    echo "<h3>12. Vérification des Chemins d'Images de Signature</h3>";
    
    if (strpos($superadmin_dashboard, '<?php echo BASE_URL; ?>${signature.signature_image}') !== false) {
        echo "✅ Chemins d'images de signature corrigés dans superadmin_dashboard.php<br>";
    } else {
        echo "❌ Chemins d'images de signature non corrigés dans superadmin_dashboard.php<br>";
    }
    
    // Test 13: Vérification de la gestion des départements
    echo "<h3>13. Vérification de la Gestion des Départements</h3>";
    
    if (strpos($superadmin_dashboard, 'onclick="viewDepartment(') !== false) {
        echo "✅ Boutons viewDepartment configurés<br>";
    } else {
        echo "❌ Boutons viewDepartment non configurés<br>";
    }
    
    if (strpos($superadmin_dashboard, 'onclick="editDepartment(') !== false) {
        echo "✅ Boutons editDepartment configurés<br>";
    } else {
        echo "❌ Boutons editDepartment non configurés<br>";
    }
    
    if (strpos($superadmin_dashboard, 'onclick="deleteDepartment(') !== false) {
        echo "✅ Boutons deleteDepartment configurés<br>";
    } else {
        echo "❌ Boutons deleteDepartment non configurés<br>";
    }
    
    echo "<h3>✅ Test Complet Terminé!</h3>";
    echo "<p>Ce script a vérifié tous les composants principaux du système.</p>";
    echo "<p>Si des erreurs sont affichées ci-dessus, elles doivent être corrigées.</p>";
    
} catch (Exception $e) {
    echo "❌ Erreur Critique: " . $e->getMessage();
}
?>
