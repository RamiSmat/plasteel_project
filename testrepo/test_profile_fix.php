<?php
// Test script to verify profile.php helper functions are working
echo "<h1>Test Profile Helper Functions</h1>";

include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>1. Test if helper functions exist</h2>";

if (function_exists('safe_display')) {
    echo "✅ safe_display function exists<br>";
} else {
    echo "❌ safe_display function not found<br>";
}

if (function_exists('safe_format_date')) {
    echo "✅ safe_format_date function exists<br>";
} else {
    echo "❌ safe_format_date function not found<br>";
}

echo "<h2>2. Test safe_display function</h2>";

$test_values = [
    'normal' => 'test value',
    'empty' => '',
    'null' => null,
    'zero' => '0',
    'whitespace' => '   '
];

foreach ($test_values as $type => $value) {
    $result = safe_display($value);
    echo "- safe_display('{$type}'): '{$result}'<br>";
}

echo "<h2>3. Test safe_format_date function</h2>";

$test_dates = [
    'normal' => '2024-01-15 10:30:00',
    'empty' => '',
    'null' => null,
    'invalid' => '0000-00-00 00:00:00',
    'timestamp' => '1705312200'
];

foreach ($test_dates as $type => $date) {
    $result = safe_format_date($date);
    echo "- safe_format_date('{$type}'): '{$result}'<br>";
}

echo "<h2>4. Test with actual user data</h2>";

try {
    // Get a sample user to test with
    $user = db_fetch_one("SELECT u.*, d.name as department_name 
                          FROM users u 
                          LEFT JOIN departments d ON u.department_id = d.id 
                          WHERE u.id = 1");
    
    if ($user) {
        echo "✅ Found user for testing:<br>";
        echo "- Username: " . safe_display($user['username']) . "<br>";
        echo "- Email: " . safe_display($user['email']) . "<br>";
        echo "- Phone: " . safe_display($user['phone']) . "<br>";
        echo "- Department: " . safe_display($user['department_name']) . "<br>";
        echo "- Created: " . safe_format_date($user['created_at']) . "<br>";
        echo "- Updated: " . safe_format_date($user['updated_at']) . "<br>";
        echo "- Is Active: " . safe_display($user['is_active']) . "<br>";
    } else {
        echo "❌ No user found for testing<br>";
    }
} catch (Exception $e) {
    echo "❌ Error testing with user data: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>Summary</h2>";
echo "<p>If all tests pass (✅), the profile.php page should work without PHP warnings.</p>";
echo "<p><a href='templates/profile.php'>Test Profile Page</a></p>";
?>
