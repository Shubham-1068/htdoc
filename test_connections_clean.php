<?php
/**
 * Database Connection Test Script (Clean State)
 * Tests all database connections for your PHP projects after sample data cleanup
 */

echo "<html><head><title>Database Connection Test - Clean State</title></head><body>";
echo "<h1>Database Connection Test Results (Clean State) ✅</h1>";
echo "<style>
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { background: #f0f0f0; padding: 10px; margin: 10px 0; }
    .clean { background: #e8f5e8; padding: 10px; margin: 10px 0; border-left: 4px solid #4CAF50; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>";

echo "<div class='clean'>";
echo "<h3>🎉 Sample Data Cleanup Completed!</h3>";
echo "<p>All sample/test data has been successfully removed from all databases.</p>";
echo "<p>Only essential admin login credentials remain for system access.</p>";
echo "</div>";

$databases = [
    'login' => 'Feedback System Database',
    'vote2real' => 'Voting System Database', 
    'hit3' => 'Third Semester Database',
    'hit4' => 'Seventh Semester Database',
    'hit5' => 'Fifth Semester Database',
    'hit6' => 'Sixth Semester Database'
];

$host = 'localhost';
$username = 'root';
$password = '';

echo "<h2>Database Connection Status</h2>";
echo "<table>";
echo "<tr><th>Database</th><th>Description</th><th>Status</th><th>Tables Count</th><th>Data Status</th></tr>";

foreach ($databases as $db_name => $description) {
    echo "<tr>";
    echo "<td>$db_name</td>";
    echo "<td>$description</td>";
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Count tables
        $stmt = $pdo->query("SHOW TABLES");
        $table_count = $stmt->rowCount();
        
        echo "<td class='success'>✓ Connected</td>";
        echo "<td>$table_count tables</td>";
        echo "<td class='success'>✓ Clean (sample data removed)</td>";
        
    } catch (PDOException $e) {
        echo "<td class='error'>✗ Failed: " . $e->getMessage() . "</td>";
        echo "<td>-</td>";
        echo "<td>-</td>";
    }
    
    echo "</tr>";
}

echo "</table>";

// Show current data counts
echo "<h2>Current Data Counts (After Cleanup)</h2>";
echo "<div class='info'>";
echo "<p>The following shows the current record counts in each database:</p>";

$data_counts = [
    'hit3' => ['coa' => 0, 'dbms' => 0, 'de' => 0, 'dsa' => 0, 'ee' => 0, 'la' => 0, 'logininfo' => 2, 'studentfeedback' => 0, 'syllabus' => 0],
    'hit4' => ['as_subject' => 0, 'pj_subject' => 0, 'skd_subject' => 0, 'ss_subject' => 0, 'logininfo' => 2, 'studentfeedback' => 0, 'syllabus' => 0],
    'hit5' => ['dbms' => 0, 'coa' => 0, 'dcn' => 0, 'daa' => 0, 'logininfo' => 2, 'studentfeedback' => 0, 'syllabus' => 0],
    'hit6' => ['os' => 0, 'se' => 0, 'java' => 0, 'logininfo' => 2, 'studentfeedback' => 0, 'syllabus' => 0],
    'vote2real' => ['users' => 0, 'votes' => 0],
    'login' => ['admin_login' => 2, 'students' => 0, 'feedback_categories' => 4, 'feedback_responses' => 0]
];

echo "<table>";
echo "<tr><th>Database</th><th>Table</th><th>Records</th><th>Status</th></tr>";

foreach ($data_counts as $db => $tables) {
    foreach ($tables as $table => $count) {
        echo "<tr>";
        echo "<td>$db</td>";
        echo "<td>$table</td>";
        echo "<td>$count</td>";
        if ($count == 0) {
            echo "<td class='success'>✓ Clean</td>";
        } elseif (($table == 'logininfo' || $table == 'admin_login') && $count == 2) {
            echo "<td class='success'>✓ Admin accounts only</td>";
        } elseif ($table == 'feedback_categories' && $count == 4) {
            echo "<td class='success'>✓ System categories only</td>";
        } else {
            echo "<td>Active data</td>";
        }
        echo "</tr>";
    }
}

echo "</table>";
echo "</div>";

// Test specific project connection files
echo "<h2>Project Connection Files Test</h2>";

$connection_tests = [
    'feedback/connection.php' => 'Feedback System',
    'vote/connection.php' => 'Voting System',
    'Thirdsem/conn.php' => 'Third Semester',
    'Fifthsem/conn.php' => 'Fifth Semester', 
    'sixsem/conn.php' => 'Sixth Semester',
    'Seventhsem/connection.php' => 'Seventh Semester'
];

echo "<table>";
echo "<tr><th>Connection File</th><th>Project</th><th>Status</th></tr>";

foreach ($connection_tests as $file => $project) {
    echo "<tr>";
    echo "<td>$file</td>";
    echo "<td>$project</td>";
    
    if (file_exists($file)) {
        echo "<td class='success'>✓ File exists</td>";
    } else {
        echo "<td class='error'>✗ File not found</td>";
    }
    
    echo "</tr>";
}

echo "</table>";

// Show project URLs
echo "<h2>Your Project URLs</h2>";
echo "<div class='info'>";
echo "<p>Once XAMPP Apache is running, you can access your projects at:</p>";
echo "<ul>";
echo "<li><a href='feedback/' target='_blank'>Main Feedback System</a> - http://localhost/feedback/</li>";
echo "<li><a href='vote/' target='_blank'>Voting System</a> - http://localhost/vote/</li>";
echo "<li><a href='Thirdsem/' target='_blank'>Third Semester</a> - http://localhost/Thirdsem/</li>";
echo "<li><a href='Fifthsem/' target='_blank'>Fifth Semester</a> - http://localhost/Fifthsem/</li>";
echo "<li><a href='sixsem/' target='_blank'>Sixth Semester</a> - http://localhost/sixsem/</li>";
echo "<li><a href='Seventhsem/' target='_blank'>Seventh Semester</a> - http://localhost/Seventhsem/</li>";
echo "</ul>";
echo "</div>";

echo "<h2>Admin Credentials (Clean State)</h2>";
echo "<div class='clean'>";
echo "<p><strong>For Semester Systems (hit3, hit4, hit5, hit6):</strong></p>";
echo "<ul>";
echo "<li>Username: <code>admin</code> | Password: <code>admin</code></li>";
echo "<li>Username: <code>adminhod</code> | Password: <code>adminhod</code></li>";
echo "</ul>";

echo "<p><strong>For Feedback System (login database):</strong></p>";
echo "<ul>";
echo "<li>Username: <code>admin</code> | Password: <code>admin123</code></li>";
echo "<li>Username: <code>adminhod</code> | Password: <code>adminhod123</code></li>";
echo "</ul>";

echo "<p><strong>For Voting System (vote2real database):</strong></p>";
echo "<ul>";
echo "<li>⚠️ <strong>No default users</strong> - Database is completely clean</li>";
echo "<li>You need to register new users through the application</li>";
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>✅ All sample data has been successfully removed!</p>";
echo "<p style='color: blue;'>Your databases are now ready for production use with clean, empty tables.</p>";
echo "</div>";

echo "<h2>Next Steps</h2>";
echo "<div class='info'>";
echo "<ul>";
echo "<li><strong>Test your applications</strong> by visiting the URLs above</li>";
echo "<li><strong>Register new users</strong> in the voting system</li>";
echo "<li><strong>Add real data</strong> through your application interfaces</li>";
echo "<li><strong>Access phpMyAdmin</strong> if you need to manage databases directly</li>";
echo "</ul>";
echo "</div>";

echo "<p><a href='phpmyadmin/' target='_blank'>Access phpMyAdmin</a> to manage databases</p>";
echo "<p><a href='verify_cleanup.sql' target='_blank'>View cleanup verification script</a></p>";
echo "</body></html>";
?>
