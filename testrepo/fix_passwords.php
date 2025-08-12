<?php
// Fix passwords for demo users
echo "<h1>Fix Demo User Passwords</h1>";

try {
    include_once('config/database.php');
    echo "✅ Database config loaded<br>";
    
    // Test database connection
    $test = db_fetch_one("SELECT 1 as test");
    if ($test) {
        echo "✅ Database connection successful<br>";
    } else {
        echo "❌ Database connection failed<br>";
        exit();
    }
    
    // Create new password hashes
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $user_password = password_hash('user123', PASSWORD_DEFAULT);
    
    echo "✅ New password hashes created<br>";
    
    // Update superadmin password
    $result = db_query("UPDATE users SET password = ? WHERE username = ?", [$admin_password, 'superadmin']);
    if ($result) {
        echo "✅ Superadmin password updated<br>";
    } else {
        echo "❌ Failed to update superadmin password<br>";
    }
    
    // Update admin password
    $result = db_query("UPDATE users SET password = ? WHERE username = ?", [$admin_password, 'admin']);
    if ($result) {
        echo "✅ Admin password updated<br>";
    } else {
        echo "❌ Failed to update admin password<br>";
    }
    
    // Update user passwords
    $users = ['user_production', 'user_qualite', 'user_technique'];
    foreach ($users as $username) {
        $result = db_query("UPDATE users SET password = ? WHERE username = ?", [$user_password, $username]);
        if ($result) {
            echo "✅ User '$username' password updated<br>";
        } else {
            echo "❌ Failed to update user '$username' password<br>";
        }
    }
    
    echo "<h2>✅ Password update completed!</h2>";
    echo "<p>You can now login with:</p>";
    echo "<ul>";
    echo "<li><strong>Super Admin:</strong> superadmin / admin123</li>";
    echo "<li><strong>Admin:</strong> admin / admin123</li>";
    echo "<li><strong>Users:</strong> user_production, user_qualite, user_technique / user123</li>";
    echo "</ul>";
    echo "<p><a href='templates/login.php'>Go to login page</a></p>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
