<?php
// Test file to verify setup
echo "<h1>Plasteel Tunisie - Test de Configuration</h1>";

// Test 1: Check if config file exists
echo "<h2>1. Test de Configuration</h2>";
if (file_exists('config/database.php')) {
    echo "✅ Fichier de configuration trouvé<br>";
} else {
    echo "❌ Fichier de configuration manquant<br>";
}

// Test 2: Check database connection
echo "<h2>2. Test de Connexion Base de Données</h2>";
try {
    include_once('config/database.php');
    echo "✅ Configuration chargée<br>";
    
    // Test PDO connection
    $test_query = db_fetch_one("SELECT 1 as test");
    if ($test_query) {
        echo "✅ Connexion à la base de données réussie<br>";
    } else {
        echo "❌ Échec de la connexion à la base de données<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "<br>";
}

// Test 3: Check if required files exist
echo "<h2>3. Test des Fichiers Requis</h2>";
$required_files = [
    'css/bootstrap.min.css',
    'css/style.css',
    'js/bootstrap.bundle.min.js',
    'js/signature.js',
    'images/logo.png',
    'templates/login.php',
    'includes/functions.php',
    'includes/session.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "✅ $file<br>";
    } else {
        echo "❌ $file manquant<br>";
    }
}

// Test 4: Check BASE_URL
echo "<h2>4. Test de BASE_URL</h2>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "CSS URL: " . BASE_URL . "css/bootstrap.min.css<br>";
echo "Logo URL: " . BASE_URL . "images/logo.png<br>";

// Test 5: Check if users table exists and has data
echo "<h2>5. Test de la Table Utilisateurs</h2>";
try {
    $users = db_fetch_all("SELECT username, role FROM users LIMIT 5");
    if ($users) {
        echo "✅ Table utilisateurs trouvée avec " . count($users) . " utilisateurs:<br>";
        foreach ($users as $user) {
            echo "- " . $user['username'] . " (" . $user['role'] . ")<br>";
        }
    } else {
        echo "❌ Table utilisateurs vide ou inexistante<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur lors de la vérification des utilisateurs: " . $e->getMessage() . "<br>";
}

echo "<h2>6. Instructions</h2>";
echo "<p>Si tous les tests sont verts (✅), vous pouvez accéder à l'application via:</p>";
echo "<a href='" . BASE_URL . "templates/login.php'>Page de connexion</a><br>";
echo "<p>Comptes de test:</p>";
echo "<ul>";
echo "<li><strong>Super Admin:</strong> superadmin / admin123</li>";
echo "<li><strong>Admin:</strong> admin / admin123</li>";
echo "<li><strong>Utilisateur:</strong> user_production / user123</li>";
echo "</ul>";
?> 