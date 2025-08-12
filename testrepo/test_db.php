<?php
// Simple database test script
echo "<h1>Database Test</h1>";

try {
    include_once('config/database.php');
    echo "✅ Database config loaded<br>";
    
    // Test connection
    $test = db_fetch_one("SELECT 1 as test");
    if ($test) {
        echo "✅ Database connection successful<br>";
    } else {
        echo "❌ Database connection failed<br>";
        exit();
    }
    
    // Check users table
    $users = db_fetch_all("SELECT id, username, email, role, is_active FROM users LIMIT 5");
    if ($users) {
        echo "✅ Users table found with " . count($users) . " users<br>";
        echo "<h3>Users:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Active</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . ($user['is_active'] ? 'Yes' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No users found in database<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
