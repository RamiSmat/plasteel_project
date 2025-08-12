<?php
// Script to create test requests for debugging
echo "<h1>Create Test Requests</h1>";

include_once('config/database.php');
include_once('includes/session.php');
include_once('includes/functions.php');

// Start session to simulate being logged in
session_start();

echo "<h2>1. Check current database state</h2>";
try {
    $request_count = db_fetch_one("SELECT COUNT(*) as count FROM requests");
    echo "Current requests in database: " . ($request_count ? $request_count['count'] : 0) . "<br>";
    
    $user_count = db_fetch_one("SELECT COUNT(*) as count FROM users");
    echo "Current users in database: " . ($user_count ? $user_count['count'] : 0) . "<br>";
    
    $dept_count = db_fetch_one("SELECT COUNT(*) as count FROM departments");
    echo "Current departments in database: " . ($dept_count ? $dept_count['count'] : 0) . "<br>";
} catch (Exception $e) {
    echo "❌ Error checking database state: " . $e->getMessage() . "<br>";
}

echo "<h2>2. Create test requests</h2>";

// Get superadmin user ID
$superadmin = db_fetch_one("SELECT id FROM users WHERE role = 'SUPERADMIN' LIMIT 1");
if (!$superadmin) {
    echo "❌ No superadmin user found. Cannot create requests.<br>";
    exit();
}

$superadmin_id = $superadmin['id'];
echo "Using superadmin ID: {$superadmin_id}<br>";

// Get some department users for assignment
$dept_users = db_fetch_all("SELECT id, username, department_id FROM users WHERE role = 'USER' LIMIT 3");
if (empty($dept_users)) {
    echo "❌ No department users found. Cannot assign requests.<br>";
    exit();
}

echo "Found " . count($dept_users) . " department users for assignment<br>";

// Create test requests
$test_requests = [
    [
        'project_name' => 'Projet Test 1 - Pièce Automobile',
        'client_name' => 'Client Test A',
        'part_number' => 'TEST-001',
        'annual_quantity' => '50000',
        'material_type' => 'Polypropylène',
        'mold_type' => 'Injection',
        'machine_tonnage' => '150',
        'assigned_to' => $dept_users[0]['id']
    ],
    [
        'project_name' => 'Projet Test 2 - Composant Électronique',
        'client_name' => 'Client Test B',
        'part_number' => 'TEST-002',
        'annual_quantity' => '100000',
        'material_type' => 'ABS',
        'mold_type' => 'Injection',
        'machine_tonnage' => '100',
        'assigned_to' => $dept_users[1]['id']
    ],
    [
        'project_name' => 'Projet Test 3 - Emballage Alimentaire',
        'client_name' => 'Client Test C',
        'part_number' => 'TEST-003',
        'annual_quantity' => '200000',
        'material_type' => 'PET',
        'mold_type' => 'Soufflage',
        'machine_tonnage' => '80',
        'assigned_to' => $dept_users[2]['id']
    ]
];

$created_count = 0;
foreach ($test_requests as $request_data) {
    try {
        // Create the request
        $sql = "INSERT INTO requests (project_name, client_name, part_number, annual_quantity, material_type, mold_type, machine_tonnage, created_by, assigned_to, status, assigned_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'ASSIGNED', NOW())";
        
        $result = db_query($sql, [
            $request_data['project_name'],
            $request_data['client_name'],
            $request_data['part_number'],
            $request_data['annual_quantity'],
            $request_data['material_type'],
            $request_data['mold_type'],
            $request_data['machine_tonnage'],
            $superadmin_id,
            $request_data['assigned_to']
        ]);
        
        if ($result) {
            $request_id = db_last_insert_id();
            echo "✅ Created request ID {$request_id}: {$request_data['project_name']}<br>";
            
            // Add to assignees table
            db_query("INSERT INTO request_assignees (request_id, user_id) VALUES (?, ?)", [$request_id, $request_data['assigned_to']]);
            
            // Create a test comment
            db_query("INSERT INTO request_comments (request_id, author_id, author_role, comment) VALUES (?, ?, ?, ?)", 
                    [$request_id, $superadmin_id, 'SUPERADMIN', 'Demande créée pour test - commentaire automatique']);
            
            $created_count++;
        } else {
            echo "❌ Failed to create request: {$request_data['project_name']}<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error creating request {$request_data['project_name']}: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>3. Verification</h2>";
echo "Created {$created_count} test requests<br>";

try {
    $final_count = db_fetch_one("SELECT COUNT(*) as count FROM requests");
    echo "Total requests in database: " . ($final_count ? $final_count['count'] : 0) . "<br>";
    
    $assigned_count = db_fetch_one("SELECT COUNT(*) as count FROM requests WHERE assigned_to IS NOT NULL");
    echo "Assigned requests: " . ($assigned_count ? $assigned_count['count'] : 0) . "<br>";
    
    $comments_count = db_fetch_one("SELECT COUNT(*) as count FROM request_comments");
    echo "Total comments: " . ($comments_count ? $comments_count['count'] : 0) . "<br>";
    
} catch (Exception $e) {
    echo "❌ Error in verification: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>Next Steps</h2>";
echo "<p>Now you can:</p>";
echo "<ol>";
echo "<li>Test the profile page to see if PHP warnings are fixed</li>";
echo "<li>Test the request details functionality in admin and user dashboards</li>";
echo "<li>Run the debug script again to see the data</li>";
echo "</ol>";
echo "<p><a href='debug_request_details.php'>Run Debug Script</a></p>";
echo "<p><a href='templates/profile.php'>Test Profile Page</a></p>";
?>
