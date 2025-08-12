<?php
// Debug script for request details issue
echo "<h1>Debug Request Details Issue</h1>";

// Include necessary files
include_once('config/database.php');
include_once('includes/functions.php');

echo "<h2>1. Database Connection Test</h2>";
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

echo "<h2>2. Check if requests table exists and has data</h2>";
try {
    $requests = db_fetch_all("SELECT id, project_name, client_name, status, assigned_to FROM requests LIMIT 5");
    if ($requests) {
        echo "✅ Found " . count($requests) . " requests:<br>";
        foreach ($requests as $req) {
            echo "- ID: {$req['id']}, Project: {$req['project_name']}, Client: {$req['client_name']}, Status: {$req['status']}, Assigned: " . ($req['assigned_to'] ?? 'None') . "<br>";
        }
    } else {
        echo "❌ No requests found in database<br>";
    }
} catch (Exception $e) {
    echo "❌ Error checking requests: " . $e->getMessage() . "<br>";
}

echo "<h2>3. Test get_request_details function</h2>";
if (!empty($requests)) {
    $first_request = $requests[0];
    $request_id = $first_request['id'];
    
    echo "Testing with request ID: {$request_id}<br>";
    
    try {
        $request_details = get_request_details($request_id);
        if ($request_details) {
            echo "✅ get_request_details returned data:<br>";
            echo "<pre>" . print_r($request_details, true) . "</pre>";
        } else {
            echo "❌ get_request_details returned null/empty<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error calling get_request_details: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>4. Test direct database query</h2>";
if (!empty($requests)) {
    $first_request = $requests[0];
    $request_id = $first_request['id'];
    
    try {
        $direct_query = db_fetch_one("SELECT r.*, u.username as created_by_name, u2.username as assigned_to_name, d.name as department_name 
                                    FROM requests r 
                                    LEFT JOIN users u ON r.created_by = u.id 
                                    LEFT JOIN users u2 ON r.assigned_to = u2.id 
                                    LEFT JOIN departments d ON u2.department_id = d.id 
                                    WHERE r.id = ?", [$request_id]);
        
        if ($direct_query) {
            echo "✅ Direct query returned data:<br>";
            echo "<pre>" . print_r($direct_query, true) . "</pre>";
        } else {
            echo "❌ Direct query returned null/empty<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error with direct query: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>5. Test admin get_request_details endpoint simulation</h2>";
if (!empty($requests)) {
    $first_request = $requests[0];
    $request_id = $first_request['id'];
    
    // Simulate what the admin endpoint does
    try {
        $request = get_request_details($request_id);
        if ($request) {
            $comments = get_request_comments($request_id);
            $signatures = get_request_signatures($request_id);
            
            $response = [
                'success' => true,
                'request' => $request,
                'comments' => $comments,
                'signatures' => $signatures
            ];
            
            echo "✅ Admin endpoint simulation successful:<br>";
            echo "<pre>" . print_r($response, true) . "</pre>";
        } else {
            echo "❌ Admin endpoint simulation failed - no request data<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error in admin endpoint simulation: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>6. Check users table for admin user</h2>";
try {
    $admin_users = db_fetch_all("SELECT id, username, role, department_id FROM users WHERE role = 'ADMIN' LIMIT 5");
    if ($admin_users) {
        echo "✅ Found " . count($admin_users) . " admin users:<br>";
        foreach ($admin_users as $admin) {
            echo "- ID: {$admin['id']}, Username: {$admin['username']}, Role: {$admin['role']}, Dept: " . ($admin['department_id'] ?? 'None') . "<br>";
        }
    } else {
        echo "❌ No admin users found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error checking admin users: " . $e->getMessage() . "<br>";
}

echo "<h2>7. Check if there are any assigned requests</h2>";
try {
    $assigned_requests = db_fetch_all("SELECT id, project_name, assigned_to FROM requests WHERE assigned_to IS NOT NULL LIMIT 5");
    if ($assigned_requests) {
        echo "✅ Found " . count($assigned_requests) . " assigned requests:<br>";
        foreach ($assigned_requests as $req) {
            echo "- ID: {$req['id']}, Project: {$req['project_name']}, Assigned to: {$req['assigned_to']}<br>";
        }
    } else {
        echo "❌ No assigned requests found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error checking assigned requests: " . $e->getMessage() . "<br>";
}

echo "<h2>8. Test user endpoint simulation</h2>";
if (!empty($assigned_requests)) {
    $first_assigned = $assigned_requests[0];
    $request_id = $first_assigned['id'];
    $user_id = $first_assigned['assigned_to'];
    
    echo "Testing user endpoint with request ID: {$request_id}, user ID: {$user_id}<br>";
    
    try {
        $user_request = db_fetch_one("SELECT r.*, u.username as created_by_name 
                                    FROM requests r 
                                    LEFT JOIN users u ON r.created_by = u.id 
                                    WHERE r.id = ? AND r.assigned_to = ?", [$request_id, $user_id]);
        
        if ($user_request) {
            echo "✅ User endpoint simulation successful:<br>";
            echo "<pre>" . print_r($user_request, true) . "</pre>";
        } else {
            echo "❌ User endpoint simulation failed - no matching request<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error in user endpoint simulation: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h2>Summary</h2>";
echo "<p>This debug script helps identify why request details are not showing in admin and user dashboards.</p>";
echo "<p>Common issues:</p>";
echo "<ul>";
echo "<li>No requests in database</li>";
echo "<li>Requests not assigned to users</li>";
echo "<li>get_request_details function returning null</li>";
echo "<li>Database query errors</li>";
echo "</ul>";
?>
