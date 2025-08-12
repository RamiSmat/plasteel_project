<?php
// Test login functionality
echo "<h1>Login Test</h1>";


try {
    include_once('config/database.php');
    include_once('includes/functions.php');
    
    echo "✅ Files loaded successfully<br>";
    
    // Test database connection
    $test = db_fetch_one("SELECT 1 as test");
    if ($test) {
        echo "✅ Database connection successful<br>";
    } else {
        echo "❌ Database connection failed<br>";
        exit();
    }
    
    // Test login with superadmin
    echo "<h3>Testing login with superadmin/admin123:</h3>";
    $result = login_user('superadmin', 'admin123');
    if ($result === false) {
        echo "❌ Login failed for superadmin<br>";
        
        // Check if user exists
        $user = db_fetch_one("SELECT * FROM users WHERE username = ?", ['superadmin']);
        if ($user) {
            echo "✅ User superadmin exists<br>";
            echo "Password hash: " . substr($user['password'], 0, 20) . "...<br>";
            
            // Test password verification
            if (password_verify('admin123', $user['password'])) {
                echo "✅ Password verification works<br>";
            } else {
                echo "❌ Password verification failed<br>";
                echo "<p>Please run <a href='fix_passwords.php'>fix_passwords.php</a> to update the passwords.</p>";
            }
        } else {
            echo "❌ User superadmin does not exist<br>";
            echo "<p>Please run <a href='setup_database.php'>setup_database.php</a> to create the database and sample users.</p>";
        }
    } else {
        echo "✅ Login successful for superadmin<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
