<?php
include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>Test du nouveau système d'approbation</h2>";

// Test 1: Vérifier la structure de la base de données
echo "<h3>1. Structure de la base de données</h3>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Vérifier la table request_signatures
    $stmt = $pdo->query("DESCRIBE request_signatures");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p><strong>Table request_signatures:</strong></p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li>{$column['Field']} - {$column['Type']}</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur de connexion: " . $e->getMessage() . "</p>";
    exit();
}

// Test 2: Vérifier les demandes et leurs statuts
echo "<h3>2. Statuts des demandes</h3>";
$stmt = $pdo->query("SELECT r.id, r.project_name, r.status, COUNT(ra.user_id) as assigned_users, COUNT(rs.user_id) as signed_users
                     FROM requests r 
                     LEFT JOIN request_assignees ra ON r.id = ra.request_id 
                     LEFT JOIN request_signatures rs ON r.id = rs.request_id 
                     GROUP BY r.id 
                     ORDER BY r.created_at DESC 
                     LIMIT 10");
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Projet</th><th>Statut</th><th>Utilisateurs Assignés</th><th>Utilisateurs Signés</th><th>Progression</th></tr>";
foreach ($requests as $request) {
    $progress = $request['assigned_users'] > 0 ? round(($request['signed_users'] / $request['assigned_users']) * 100, 1) : 0;
    $progress_color = $progress == 100 ? 'green' : ($progress > 50 ? 'orange' : 'red');
    
    echo "<tr>";
    echo "<td>{$request['id']}</td>";
    echo "<td>{$request['project_name']}</td>";
    echo "<td><span style='color: {$progress_color};'>{$request['status']}</span></td>";
    echo "<td>{$request['assigned_users']}</td>";
    echo "<td>{$request['signed_users']}</td>";
    echo "<td style='color: {$progress_color};'>{$progress}%</td>";
    echo "</tr>";
}
echo "</table>";

// Test 3: Vérifier les signatures par demande
echo "<h3>3. Détails des signatures</h3>";
if (!empty($requests)) {
    $test_request_id = $requests[0]['id'];
    
    $stmt = $pdo->prepare("SELECT rs.*, u.username, d.name as department_name, r.status as request_status
                           FROM request_signatures rs 
                           JOIN users u ON rs.user_id = u.id 
                           JOIN departments d ON u.department_id = d.id 
                           JOIN requests r ON rs.request_id = r.id 
                           WHERE rs.request_id = ? 
                           ORDER BY rs.signed_at ASC");
    $stmt->execute([$test_request_id]);
    $signatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($signatures) {
        echo "<p><strong>Signatures pour la demande ID {$test_request_id}:</strong></p>";
        echo "<ul>";
        foreach ($signatures as $signature) {
            $decision_color = $signature['decision'] === 'APPROVED' ? 'green' : 'red';
            echo "<li><strong>{$signature['username']}</strong> ({$signature['department_name']}) - ";
            echo "<span style='color: {$decision_color};'>{$signature['decision']}</span>";
            echo " - {$signature['signed_at']}</li>";
        }
        echo "</ul>";
        
        // Vérifier le statut de la demande
        $request_status = $signatures[0]['request_status'];
        echo "<p><strong>Statut actuel de la demande:</strong> <span style='color: blue;'>{$request_status}</span></p>";
        
        // Vérifier si tous les utilisateurs assignés ont signé
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM request_assignees WHERE request_id = ?");
        $stmt->execute([$test_request_id]);
        $total_assigned = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM request_signatures WHERE request_id = ? AND decision = 'APPROVED'");
        $stmt->execute([$test_request_id]);
        $total_approved = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        echo "<p><strong>Utilisateurs assignés:</strong> {$total_assigned}</p>";
        echo "<p><strong>Utilisateurs ayant approuvé:</strong> {$total_approved}</p>";
        
        if ($total_approved == $total_assigned && $total_assigned > 0) {
            echo "<p style='color: green;'>✅ Tous les utilisateurs ont approuvé. La demande devrait être en statut 'PENDING_SUPERADMIN'</p>";
        } elseif ($total_approved > 0) {
            echo "<p style='color: orange;'>⚠️ {$total_approved} sur {$total_assigned} utilisateurs ont approuvé</p>";
        } else {
            echo "<p style='color: red;'>❌ Aucun utilisateur n'a encore approuvé</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Aucune signature trouvée pour cette demande</p>";
    }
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

echo "<h3>5. Résumé du nouveau système</h3>";
echo "<p><strong>Comment ça fonctionne maintenant:</strong></p>";
echo "<ol>";
echo "<li><strong>Chaque utilisateur doit signer individuellement</strong> - le statut ne change pas immédiatement</li>";
echo "<li><strong>Quand tous les utilisateurs approuvent</strong> → statut devient 'PENDING_SUPERADMIN'</li>";
echo "<li><strong>Le superadmin peut alors faire la validation finale</strong> → statut devient 'VALIDATED'</li>";
echo "<li><strong>Si un utilisateur refuse</strong> → statut devient immédiatement 'DECLINED'</li>";
echo "</ol>";

echo "<p><strong>Avantages:</strong></p>";
echo "<ul>";
echo "<li>Chaque département doit donner son accord</li>";
echo "<li>Le superadmin garde le contrôle final</li>";
echo "<li>Suivi clair de la progression des approbations</li>";
echo "<li>Statuts plus précis et informatifs</li>";
echo "</ul>";

echo "<p style='color: green;'>✅ Le nouveau système d'approbation est maintenant en place !</p>";
?>
