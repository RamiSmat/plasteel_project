<?php
// Final test script for profile.php
echo "<h1>Test Profile.php Final Fix</h1>";

include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>1. Test Database Connection</h2>";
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

echo "<h2>2. Test User Data Retrieval</h2>";
try {
    // Test the exact query used in profile.php
    $user_id = 1; // Test with first user
    $user = db_fetch_one("SELECT u.*, d.name as department_name 
                          FROM users u 
                          LEFT JOIN departments d ON u.department_id = d.id 
                          WHERE u.id = ?", [$user_id]);
    
    if ($user) {
        echo "✅ User data retrieved successfully for ID {$user_id}<br>";
        
        // Test array_merge with default values (same as in profile.php)
        $default_user = [
            'username' => '',
            'email' => '',
            'phone' => '',
            'role' => '',
            'department_name' => '',
            'is_active' => 0,
            'created_at' => null,
            'updated_at' => null
        ];
        
        $merged_user = array_merge($default_user, $user);
        
        echo "✅ Array merge successful<br>";
        echo "User data after merge:<br>";
        echo "<pre>" . print_r($merged_user, true) . "</pre>";
        
        // Test all the display logic that profile.php uses
        echo "<h3>Testing Display Logic:</h3>";
        echo "- Username: " . htmlspecialchars($merged_user['username']) . "<br>";
        echo "- Email: " . htmlspecialchars($merged_user['email'] ?: 'Non renseigné') . "<br>";
        echo "- Phone: " . htmlspecialchars($merged_user['phone'] ?: 'Non renseigné') . "<br>";
        echo "- Role: " . htmlspecialchars($merged_user['role']) . "<br>";
        echo "- Department: " . htmlspecialchars($merged_user['department_name'] ?: 'Non assigné') . "<br>";
        echo "- Is Active: " . ($merged_user['is_active'] ? 'Actif' : 'Inactif') . "<br>";
        echo "- Created: " . ($merged_user['created_at'] ? format_date($merged_user['created_at']) : 'Non renseigné') . "<br>";
        echo "- Updated: " . ($merged_user['updated_at'] ? format_date($merged_user['updated_at']) : 'Non renseigné') . "<br>";
        
    } else {
        echo "❌ No user found with ID {$user_id}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error testing user data: " . $e->getMessage() . "<br>";
}

echo "<h2>3. Test Edge Cases</h2>";

// Test with null values
echo "<h3>Testing with null values:</h3>";
$test_user = [
    'username' => 'test_user',
    'email' => null,
    'phone' => null,
    'role' => 'USER',
    'department_name' => null,
    'is_active' => null,
    'created_at' => null,
    'updated_at' => null
];

echo "- Username: " . htmlspecialchars($test_user['username']) . "<br>";
echo "- Email: " . htmlspecialchars($test_user['email'] ?: 'Non renseigné') . "<br>";
echo "- Phone: " . htmlspecialchars($test_user['phone'] ?: 'Non renseigné') . "<br>";
echo "- Department: " . htmlspecialchars($test_user['department_name'] ?: 'Non assigné') . "<br>";
echo "- Is Active: " . ($test_user['is_active'] ? 'Actif' : 'Inactif') . "<br>";
echo "- Created: " . ($test_user['created_at'] ? format_date($test_user['created_at']) : 'Non renseigné') . "<br>";
echo "- Updated: " . ($test_user['updated_at'] ? format_date($test_user['updated_at']) : 'Non renseigné') . "<br>";

echo "<h2>4. Test Form Values</h2>";
echo "<h3>Testing form input values:</h3>";
echo "- Email input value: " . htmlspecialchars($test_user['email']) . "<br>";
echo "- Phone input value: " . htmlspecialchars($test_user['phone']) . "<br>";

echo "<h2>5. Test Session Handling</h2>";
// Simulate session
session_start();
$_SESSION['user_id'] = 1;

echo "Session user_id: " . ($_SESSION['user_id'] ?? 'NULL') . "<br>";
echo "Session user_id with null coalescing: " . ($_SESSION['user_id'] ?? null) . "<br>";

echo "<hr>";
echo "<h2>Summary</h2>";
echo "<p>If all tests pass (✅), the profile.php page should work without any PHP warnings.</p>";
echo "<p>The key fixes applied:</p>";
echo "<ul>";
echo "<li>✅ Added default values for all user fields using array_merge</li>";
echo "<li>✅ Used null coalescing operator (??) for safe array access</li>";
echo "<li>✅ Added proper error handling for missing user data</li>";
echo "<li>✅ Used ternary operators for conditional display</li>";
echo "<li>✅ Added input validation for form submissions</li>";
echo "</ul>";
echo "<p><a href='templates/profile.php'>Test Profile Page</a></p>";
echo "<p><a href='debug_profile_issue.php'>Run Debug Script</a></p>";
?>
