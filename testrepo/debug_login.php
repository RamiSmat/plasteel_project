<?php
// Debug script for login issues
echo "<h1>Debug Login - Plasteel Tunisie</h1>";

try {
    include_once('config/database.php');
    echo "✅ Configuration chargée<br>";
    
    // Test database connection
    $test = db_fetch_one("SELECT 1 as test");
    if ($test) {
        echo "✅ Connexion à la base de données réussie<br>";
    } else {
        echo "❌ Échec de la connexion à la base de données<br>";
        exit();
    }
    
    // Check if users table exists
    $users_count = db_fetch_one("SELECT COUNT(*) as count FROM users");
    if ($users_count) {
        echo "✅ Table users trouvée avec " . $users_count['count'] . " utilisateurs<br>";
    } else {
        echo "❌ Table users vide ou inexistante<br>";
        exit();
    }
    
    // List all users
    echo "<h3>Utilisateurs dans la base de données:</h3>";
    $users = db_fetch_all("SELECT id, username, email, role, is_active FROM users");
    if ($users) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . ($user['is_active'] ? 'Oui' : 'Non') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test specific user login
    echo "<h3>Test de connexion pour 'admin':</h3>";
    $admin_user = db_fetch_one("SELECT * FROM users WHERE username = ? AND is_active = 1", ['admin']);
    if ($admin_user) {
        echo "✅ Utilisateur 'admin' trouvé<br>";
        echo "ID: " . $admin_user['id'] . "<br>";
        echo "Role: " . $admin_user['role'] . "<br>";
        echo "Password hash: " . substr($admin_user['password'], 0, 20) . "...<br>";
        
        // Test password verification
        $test_password = 'admin123';
        if (password_verify($test_password, $admin_user['password'])) {
            echo "✅ Mot de passe 'admin123' valide<br>";
        } else {
            echo "❌ Mot de passe 'admin123' invalide<br>";
            
            // Show what the hash should be
            $correct_hash = password_hash('admin123', PASSWORD_DEFAULT);
            echo "Hash correct pour 'admin123': " . $correct_hash . "<br>";
        }
    } else {
        echo "❌ Utilisateur 'admin' non trouvé ou inactif<br>";
    }
    
    // Test superadmin
    echo "<h3>Test de connexion pour 'superadmin':</h3>";
    $superadmin_user = db_fetch_one("SELECT * FROM users WHERE username = ? AND is_active = 1", ['superadmin']);
    if ($superadmin_user) {
        echo "✅ Utilisateur 'superadmin' trouvé<br>";
        echo "ID: " . $superadmin_user['id'] . "<br>";
        echo "Role: " . $superadmin_user['role'] . "<br>";
        
        $test_password = 'admin123';
        if (password_verify($test_password, $superadmin_user['password'])) {
            echo "✅ Mot de passe 'admin123' valide<br>";
        } else {
            echo "❌ Mot de passe 'admin123' invalide<br>";
        }
    } else {
        echo "❌ Utilisateur 'superadmin' non trouvé ou inactif<br>";
    }
    
    echo "<h3>Instructions:</h3>";
    echo "<p>Si les utilisateurs n'existent pas ou ont des mots de passe incorrects, exécutez:</p>";
    echo "<a href='setup_database.php'>setup_database.php</a>";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?> 