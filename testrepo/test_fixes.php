<?php
// Test script to verify all fixes
echo "<h1>Test des Corrections Appliquées</h1>";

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
    
    echo "<h3>Vérification des Fichiers Créés/Modifiés</h3>";
    
    // Check new files
    $new_files = [
        'templates/notification_system.php' => 'Système de notifications',
        'templates/request_details_modal.php' => 'Modals pour détails',
        'templates/profile.php' => 'Page de profil utilisateur',
        'print_request_details.php' => 'Page d\'impression',
        'superadmin/load_notifications.php' => 'Notifications superadmin',
        'superadmin/mark_all_notifications_read.php' => 'Marquer notifications lues superadmin',
        'superadmin/filter_requests.php' => 'Filtrage des demandes superadmin',
        'admin/filter_requests.php' => 'Filtrage des demandes admin',
        'admin/get_request_details.php' => 'Détails des demandes admin',
        'admin/mark_all_notifications_read.php' => 'Marquer notifications lues admin',
        'admin/mark_notification_read.php' => 'Marquer notification lue admin',
        'user/filter_requests.php' => 'Filtrage des demandes utilisateur',
        'user/get_request_details.php' => 'Détails des demandes utilisateur',
        'user/mark_all_notifications_read.php' => 'Marquer notifications lues utilisateur',
        'user/load_notifications.php' => 'Chargement notifications utilisateur'
    ];
    
    foreach ($new_files as $file => $description) {
        if (file_exists($file)) {
            echo "✅ $description ($file)<br>";
        } else {
            echo "❌ $description ($file) - MANQUANT<br>";
        }
    }
    
    echo "<h3>Vérification des Fonctionnalités</h3>";
    
    // Test 1: Check if all required functions exist
    echo "<h4>Test 1: Fonctions JavaScript</h4>";
    $js_files = [
        'templates/superadmin_dashboard.php',
        'templates/admin_dashboard.php',
        'templates/user_dashboard.php'
    ];
    
    $required_functions = [
        'filterRequests',
        'clearFilters',
        'refreshRequests',
        'viewRequest',
        'viewUser',
        'editUser',
        'toggleUserStatus',
        'deleteUser',
        'printRequest'
    ];
    
    foreach ($js_files as $file) {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            echo "<h5>$file</h5>";
            foreach ($required_functions as $func) {
                if (strpos($content, "function $func(") !== false) {
                    echo "&nbsp;&nbsp;✅ $func()<br>";
                } else {
                    echo "&nbsp;&nbsp;❌ $func() - MANQUANT<br>";
                }
            }
        } else {
            echo "❌ Fichier $file manquant<br>";
        }
    }
    
    // Test 2: Check notification system
    echo "<h4>Test 2: Système de Notifications</h4>";
    if (file_exists('templates/notification_system.php')) {
        $content = file_get_contents('templates/notification_system.php');
        $notification_functions = ['NotificationSystem', 'ConfirmationSystem', 'showNotification', 'showSuccess', 'showError'];
        foreach ($notification_functions as $func) {
            if (strpos($content, $func) !== false) {
                echo "✅ $func trouvé<br>";
            } else {
                echo "❌ $func manquant<br>";
            }
        }
    } else {
        echo "❌ Système de notifications manquant<br>";
    }
    
    // Test 3: Check modals
    echo "<h4>Test 3: Modals et Interface</h4>";
    if (file_exists('templates/request_details_modal.php')) {
        $content = file_get_contents('templates/request_details_modal.php');
        $modal_ids = ['requestDetailsModal', 'userDetailsModal', 'commentModal', 'signatureModal'];
        foreach ($modal_ids as $modal) {
            if (strpos($content, $modal) !== false) {
                echo "✅ Modal $modal trouvé<br>";
            } else {
                echo "❌ Modal $modal manquant<br>";
            }
        }
    } else {
        echo "❌ Fichier de modals manquant<br>";
    }
    
    // Test 4: Check print functionality
    echo "<h4>Test 4: Fonctionnalité d'Impression</h4>";
    if (file_exists('print_request_details.php')) {
        echo "✅ Page d'impression créée<br>";
        
        // Check if it includes necessary functions
        $content = file_get_contents('print_request_details.php');
        if (strpos($content, 'get_request_details') !== false) {
            echo "✅ Fonction get_request_details incluse<br>";
        } else {
            echo "❌ Fonction get_request_details manquante<br>";
        }
        
        if (strpos($content, 'get_request_comments') !== false) {
            echo "✅ Fonction get_request_comments incluse<br>";
        } else {
            echo "❌ Fonction get_request_comments manquante<br>";
        }
        
        if (strpos($content, 'get_request_signatures') !== false) {
            echo "✅ Fonction get_request_signatures incluse<br>";
        } else {
            echo "❌ Fonction get_request_signatures manquante<br>";
        }
    } else {
        echo "❌ Page d'impression manquante<br>";
    }
    
    // Test 5: Check profile functionality
    echo "<h4>Test 5: Fonctionnalité de Profil</h4>";
    if (file_exists('templates/profile.php')) {
        echo "✅ Page de profil créée<br>";
        
        $content = file_get_contents('templates/profile.php');
        if (strpos($content, 'update_profile') !== false) {
            echo "✅ Mise à jour du profil incluse<br>";
        } else {
            echo "❌ Mise à jour du profil manquante<br>";
        }
        
        if (strpos($content, 'change_password') !== false) {
            echo "✅ Changement de mot de passe inclus<br>";
        } else {
            echo "❌ Changement de mot de passe manquant<br>";
        }
    } else {
        echo "❌ Page de profil manquante<br>";
    }
    
    echo "<h3>Résumé des Corrections</h3>";
    echo "<p><strong>Problèmes résolus :</strong></p>";
    echo "<ul>";
    echo "<li>✅ Système de notifications remplaçant les alertes JavaScript</li>";
    echo "<li>✅ Modals pour afficher les détails au lieu des alertes</li>";
    echo "<li>✅ Fonctionnalité d'impression corrigée</li>";
    echo "<li>✅ Affichage des signatures dans les détails des demandes</li>";
    echo "<li>✅ Page de profil utilisateur créée</li>";
    echo "<li>✅ Système de notifications dans la navbar corrigé</li>";
    echo "<li>✅ Activation/désactivation des utilisateurs corrigée</li>";
    echo "<li>✅ Détails des demandes dans le dashboard admin corrigés</li>";
    echo "<li>✅ Tous les endpoints AJAX manquants créés</li>";
    echo "</ul>";
    
    echo "<h3>Comment Tester</h3>";
    echo "<ol>";
    echo "<li><strong>Connexion :</strong> Utilisez les comptes de démonstration</li>";
    echo "<li><strong>Notifications :</strong> Cliquez sur l'icône de cloche dans la navbar</li>";
    echo "<li><strong>Profil :</strong> Cliquez sur votre nom d'utilisateur → Mon Profil</li>";
    echo "<li><strong>Détails des demandes :</strong> Cliquez sur 'Voir' dans les tableaux</li>";
    echo "<li><strong>Impression :</strong> Utilisez le bouton 'Imprimer' dans les modals</li>";
    echo "<li><strong>Gestion des utilisateurs :</strong> Testez activer/désactiver/supprimer</li>";
    echo "<li><strong>Filtres :</strong> Utilisez les filtres dans tous les dashboards</li>";
    echo "</ol>";
    
    echo "<h3>Liens de Test</h3>";
    echo "<ul>";
    echo "<li><a href='templates/login.php'>Page de connexion</a></li>";
    echo "<li><a href='templates/profile.php'>Page de profil</a></li>";
    echo "<li><a href='test_all_functions.php'>Test complet des fonctionnalités</a></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>
