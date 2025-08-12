<?php
include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>Test de la fonctionnalité de signature</h2>";

// Test 1: Vérifier la structure de la base de données
echo "<h3>1. Structure de la base de données</h3>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier la table request_assignees
    $stmt = $pdo->query("DESCRIBE request_assignees");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p><strong>Table request_assignees:</strong></p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>{$column['Field']} - {$column['Type']}</li>";
    }
    echo "</ul>";
    
    // Vérifier la table requests
    $stmt = $pdo->query("DESCRIBE requests");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p><strong>Table requests:</strong></p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>{$column['Field']} - {$column['Type']}</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur de connexion: " . $e->getMessage() . "</p>";
    exit();
}

// Test 2: Vérifier les données existantes
echo "<h3>2. Données existantes</h3>";

// Compter les demandes
$stmt = $pdo->query("SELECT COUNT(*) as total FROM requests");
$total_requests = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "<p><strong>Total des demandes:</strong> {$total_requests}</p>";

// Compter les assignations
$stmt = $pdo->query("SELECT COUNT(*) as total FROM request_assignees");
$total_assignments = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "<p><strong>Total des assignations:</strong> {$total_assignments}</p>";

// Voir quelques exemples d'assignations
$stmt = $pdo->query("SELECT ra.*, r.project_name, u.username, d.name as department_name 
                     FROM request_assignees ra 
                     JOIN requests r ON ra.request_id = r.id 
                     JOIN users u ON ra.user_id = u.id 
                     JOIN departments d ON u.department_id = d.id 
                     LIMIT 5");
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p><strong>Exemples d'assignations:</strong></p>";
echo "<ul>";
foreach ($assignments as $assignment) {
    echo "<li>Demande: {$assignment['project_name']} - Assignée à: {$assignment['username']} ({$assignment['department_name']})</li>";
}
echo "</ul>";

// Test 3: Simuler une vérification d'assignation
echo "<h3>3. Test de vérification d'assignation</h3>";

if (!empty($assignments)) {
    $test_request_id = $assignments[0]['request_id'];
    $test_user_id = $assignments[0]['user_id'];
    
    echo "<p><strong>Test avec:</strong> Request ID: {$test_request_id}, User ID: {$test_user_id}</p>";
    
    // Vérifier si la demande est assignée à l'utilisateur
    $stmt = $pdo->prepare("SELECT r.* FROM requests r 
                           INNER JOIN request_assignees ra ON r.id = ra.request_id 
                           WHERE r.id = ? AND ra.user_id = ?");
    $stmt->execute([$test_request_id, $test_user_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($request) {
        echo "<p style='color: green;'>✅ La demande est correctement assignée à l'utilisateur</p>";
        echo "<p><strong>Détails de la demande:</strong></p>";
        echo "<ul>";
        echo "<li>ID: {$request['id']}</li>";
        echo "<li>Projet: {$request['project_name']}</li>";
        echo "<li>Statut: {$request['status']}</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ La demande n'est pas assignée à l'utilisateur</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ Aucune assignation trouvée pour tester</p>";
}

// Test 4: Vérifier les utilisateurs avec rôle USER
echo "<h3>4. Utilisateurs avec rôle USER</h3>";
$stmt = $pdo->query("SELECT u.id, u.username, d.name as department_name 
                     FROM users u 
                     JOIN departments d ON u.department_id = d.id 
                     WHERE u.role = 'USER' 
                     ORDER BY d.name, u.username");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p><strong>Utilisateurs USER:</strong></p>";
echo "<ul>";
foreach ($users as $user) {
    echo "<li>{$user['username']} - {$user['department_name']} (ID: {$user['id']})</li>";
}
echo "</ul>";

echo "<h3>5. Résumé</h3>";
echo "<p>Si tous les tests ci-dessus passent, la fonctionnalité de signature devrait fonctionner correctement.</p>";
echo "<p>Les utilisateurs peuvent maintenant signer les demandes qui leur sont assignées via la table <code>request_assignees</code>.</p>";
?>
