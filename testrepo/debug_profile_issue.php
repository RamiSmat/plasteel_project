<?php
// Debug script for profile.php undefined array key issues
echo "<h1>Debug Profile.php Issues</h1>";

include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>1. Check database connection</h2>";
try {
    $test_query = db_fetch_one("SELECT 1 as test");
    if ($test_query) {
        echo "✅ Database connection successful<br>";
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<h2>2. Check users table structure</h2>";
try {
    $columns = db_fetch_all("SHOW COLUMNS FROM users");
    if ($columns) {
        echo "✅ Users table columns:<br>";
        foreach ($columns as $col) {
            echo "- {$col['Field']}: {$col['Type']} " . ($col['Null'] === 'YES' ? '(NULL)' : '(NOT NULL)') . " Default: " . ($col['Default'] ?? 'NULL') . "<br>";
        }
    } else {
        echo "❌ Could not get table structure<br>";
    }
} catch (Exception $e) {
    echo "❌ Error getting table structure: " . $e->getMessage() . "<br>";
}

echo "<h2>3. Check sample user data</h2>";
try {
    $users = db_fetch_all("SELECT id, username, email, phone, department_id, role, is_active, created_at, updated_at FROM users LIMIT 3");
    if ($users) {
        echo "✅ Found " . count($users) . " users:<br>";
        foreach ($users as $user) {
            echo "<hr><strong>User ID: {$user['id']}</strong><br>";
            echo "- Username: " . ($user['username'] ?? 'NULL') . "<br>";
            echo "- Email: " . ($user['email'] ?? 'NULL') . "<br>";
            echo "- Phone: " . ($user['phone'] ?? 'NULL') . "<br>";
            echo "- Department ID: " . ($user['department_id'] ?? 'NULL') . "<br>";
            echo "- Role: " . ($user['role'] ?? 'NULL') . "<br>";
            echo "- Is Active: " . ($user['is_active'] ?? 'NULL') . "<br>";
            echo "- Created At: " . ($user['created_at'] ?? 'NULL') . "<br>";
            echo "- Updated At: " . ($user['updated_at'] ?? 'NULL') . "<br>";
        }
    } else {
        echo "❌ No users found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error getting user data: " . $e->getMessage() . "<br>";
}

echo "<h2>4. Test the exact query used in profile.php</h2>";
try {
    $user_id = 1; // Test with first user
    $user = db_fetch_one("SELECT u.*, d.name as department_name 
                          FROM users u 
                          LEFT JOIN departments d ON u.department_id = d.id 
                          WHERE u.id = ?", [$user_id]);
    
    if ($user) {
        echo "✅ Query successful for user ID {$user_id}:<br>";
        echo "<pre>" . print_r($user, true) . "</pre>";
        
        echo "<h3>Testing safe_display with this data:</h3>";
        echo "- Username: " . safe_display($user['username']) . "<br>";
        echo "- Email: " . safe_display($user['email']) . "<br>";
        echo "- Phone: " . safe_display($user['phone']) . "<br>";
        echo "- Department: " . safe_display($user['department_name']) . "<br>";
        echo "- Created: " . safe_format_date($user['created_at']) . "<br>";
        echo "- Updated: " . safe_format_date($user['updated_at']) . "<br>";
        echo "- Is Active: " . safe_display($user['is_active']) . "<br>";
        
    } else {
        echo "❌ Query failed for user ID {$user_id}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error testing query: " . $e->getMessage() . "<br>";
}

echo "<h2>5. Check if departments table exists and has data</h2>";
try {
    $dept_count = db_fetch_one("SELECT COUNT(*) as count FROM departments");
    echo "Departments in database: " . ($dept_count ? $dept_count['count'] : 0) . "<br>";
    
    if ($dept_count && $dept_count['count'] > 0) {
        $depts = db_fetch_all("SELECT id, name FROM departments LIMIT 5");
        echo "Sample departments:<br>";
        foreach ($depts as $dept) {
            echo "- ID: {$dept['id']}, Name: {$dept['name']}<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error checking departments: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>Summary</h2>";
echo "<p>This debug script helps identify why profile.php is getting undefined array key warnings.</p>";
echo "<p>Common issues:</p>";
echo "<ul>";
echo "<li>Missing columns in users table</li>";
echo "<li>NULL values in required fields</li>";
echo "<li>JOIN with departments table failing</li>";
echo "<li>Database schema mismatch</li>";
echo "</ul>";
echo "<p><a href='templates/profile.php'>Test Profile Page</a></p>";
?>
