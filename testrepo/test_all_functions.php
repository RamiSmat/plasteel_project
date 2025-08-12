<?php
// Comprehensive test script for all functionality
echo "<h1>Test Complet de Toutes les Fonctionnalités</h1>";

// Define BASE_URL
define('BASE_URL', 'http://localhost/testrepo/');

try {
    include_once('config/database.php');
    include_once('includes/functions.php');
    
    echo "✅ Configuration chargée<br>";
    
    // Test database connection
    $test = db_fetch_one("SELECT 1 as test");
    if ($test) {
        echo "✅ Connexion à la base de données réussie<br>";
    } else {
        echo "❌ Connexion à la base de données échouée<br>";
        exit();
    }
    
    // Test 1: Check if all required tables exist
    echo "<h3>Test 1: Vérification des tables</h3>";
    $tables = ['users', 'departments', 'requests', 'request_comments', 'request_signatures', 'notifications'];
    foreach ($tables as $table) {
        $result = db_fetch_one("SHOW TABLES LIKE ?", [$table]);
        if ($result) {
            echo "✅ Table '$table' existe<br>";
        } else {
            echo "❌ Table '$table' manquante<br>";
        }
    }
    
    // Test 2: Check if demo users exist
    echo "<h3>Test 2: Vérification des utilisateurs de démonstration</h3>";
    $demo_users = ['superadmin', 'admin', 'user_production', 'user_qualite', 'user_technique'];
    foreach ($demo_users as $username) {
        $user = db_fetch_one("SELECT id, username, role, is_active FROM users WHERE username = ?", [$username]);
        if ($user) {
            echo "✅ Utilisateur '$username' existe (ID: {$user['id']}, Rôle: {$user['role']}, Actif: " . ($user['is_active'] ? 'Oui' : 'Non') . ")<br>";
        } else {
            echo "❌ Utilisateur '$username' manquant<br>";
        }
    }
    
    // Test 3: Check if departments exist
    echo "<h3>Test 3: Vérification des départements</h3>";
    $departments = get_departments();
    if ($departments) {
        echo "✅ " . count($departments) . " départements trouvés:<br>";
        foreach ($departments as $dept) {
            echo "&nbsp;&nbsp;• {$dept['name']}<br>";
        }
    } else {
        echo "❌ Aucun département trouvé<br>";
    }
    
    // Test 4: Test login functionality
    echo "<h3>Test 4: Test de connexion</h3>";
    $test_login = login_user('superadmin', 'admin123');
    if ($test_login === false) {
        echo "❌ Échec de connexion pour superadmin/admin123<br>";
        
        // Check password
        $user = db_fetch_one("SELECT password FROM users WHERE username = ?", ['superadmin']);
        if ($user) {
            if (password_verify('admin123', $user['password'])) {
                echo "✅ Mot de passe correct<br>";
            } else {
                echo "❌ Mot de passe incorrect<br>";
                echo "<p><a href='fix_passwords.php'>Cliquez ici pour corriger les mots de passe</a></p>";
            }
        }
    } else {
        echo "✅ Connexion réussie pour superadmin<br>";
    }
    
    // Test 5: Check if all required files exist
    echo "<h3>Test 5: Vérification des fichiers requis</h3>";
    $required_files = [
        'templates/login.php',
        'templates/signup.php',
        'templates/superadmin_dashboard.php',
        'templates/admin_dashboard.php',
        'templates/user_dashboard.php',
        'templates/request_details_modal.php',
        'admin/filter_requests.php',
        'admin/get_request_details.php',
        'admin/mark_all_notifications_read.php',
        'admin/mark_notification_read.php',
        'user/filter_requests.php',
        'user/get_request_details.php',
        'user/mark_all_notifications_read.php',
        'user/load_notifications.php',
        'superadmin/filter_requests.php',
        'superadmin/get_request_details.php',
        'superadmin/get_user.php',
        'superadmin/toggle_user_status.php',
        'superadmin/delete_user.php',
        'superadmin/edit_user.php',
        'superadmin/delete_request.php',
        'superadmin/assign_request.php'
    ];
    
    foreach ($required_files as $file) {
        if (file_exists($file)) {
            echo "✅ Fichier '$file' existe<br>";
        } else {
            echo "❌ Fichier '$file' manquant<br>";
        }
    }
    
    // Test 6: Check JavaScript functions
    echo "<h3>Test 6: Vérification des fonctions JavaScript</h3>";
    $js_files = [
        'templates/superadmin_dashboard.php',
        'templates/admin_dashboard.php',
        'templates/user_dashboard.php'
    ];
    
    $required_js_functions = [
        'filterRequests',
        'clearFilters',
        'refreshRequests',
        'viewRequest',
        'viewUser',
        'editUser',
        'toggleUserStatus',
        'deleteUser',
        'addComment',
        'signRequest'
    ];
    
    foreach ($js_files as $file) {
        $content = file_get_contents($file);
        echo "<h4>Fichier: $file</h4>";
        foreach ($required_js_functions as $func) {
            if (strpos($content, "function $func(") !== false) {
                echo "✅ Fonction '$func' trouvée<br>";
            } else {
                echo "❌ Fonction '$func' manquante<br>";
            }
        }
    }
    
    echo "<h3>Résumé des Tests</h3>";
    echo "<p>Si tous les tests sont passés avec ✅, l'application devrait fonctionner correctement.</p>";
    echo "<p>Si des tests échouent avec ❌, veuillez :</p>";
    echo "<ul>";
    echo "<li>Exécuter <a href='setup_database.php'>setup_database.php</a> pour recréer la base de données</li>";
    echo "<li>Exécuter <a href='fix_passwords.php'>fix_passwords.php</a> pour corriger les mots de passe</li>";
    echo "<li>Vérifier que tous les fichiers requis existent</li>";
    echo "</ul>";
    
    echo "<h3>Liens de Test</h3>";
    echo "<ul>";
    echo "<li><a href='templates/login.php'>Page de connexion</a></li>";
    echo "<li><a href='templates/signup.php'>Page d'inscription</a></li>";
    echo "<li><a href='test_login.php'>Test de connexion</a></li>";
    echo "<li><a href='test_db.php'>Test de base de données</a></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>
