<?php
/**
 * Database Diagnostic Script
 * Identifies and fixes database connection issues
 */

echo "<html><head><title>Database Diagnostic Tool</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    .info { background: #e3f2fd; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3; }
    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    th { background-color: #f2f2f2; font-weight: bold; }
    .fix-button { background: #4CAF50; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
    .fix-button:hover { background: #45a049; }
    h1, h2 { color: #333; }
    .section { margin: 30px 0; padding: 20px; background: #fafafa; border-radius: 5px; }
</style></head><body>";

echo "<div class='container'>";
echo "<h1>🔧 Database Diagnostic Tool</h1>";

// Test MySQL connection
echo "<div class='section'>";
echo "<h2>1. MySQL Server Connection Test</h2>";
try {
    $mysql_test = new mysqli("localhost", "root", "");
    if ($mysql_test->connect_error) {
        echo "<p class='error'>❌ MySQL Connection Failed: " . $mysql_test->connect_error . "</p>";
        echo "<div class='info'>Make sure XAMPP MySQL service is running in the Control Panel.</div>";
    } else {
        echo "<p class='success'>✅ MySQL Server Connected Successfully</p>";
        $mysql_test->close();
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ MySQL Connection Error: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Database existence check
echo "<div class='section'>";
echo "<h2>2. Database Existence Check</h2>";
$required_databases = ['hit3', 'hit4', 'hit5', 'hit6', 'login', 'vote2real'];
$mysql = new mysqli("localhost", "root", "");

echo "<table>";
echo "<tr><th>Database</th><th>Status</th><th>Tables Count</th><th>Action</th></tr>";

foreach ($required_databases as $db_name) {
    $db_exists = $mysql->select_db($db_name);
    echo "<tr>";
    echo "<td>$db_name</td>";
    
    if ($db_exists) {
        echo "<td class='success'>✅ Exists</td>";
        
        // Count tables
        $result = $mysql->query("SHOW TABLES");
        $table_count = $result ? $result->num_rows : 0;
        echo "<td>$table_count tables</td>";
        
        if ($table_count == 0) {
            echo "<td class='warning'>⚠️ No tables found</td>";
        } else {
            echo "<td class='success'>✅ OK</td>";
        }
    } else {
        echo "<td class='error'>❌ Missing</td>";
        echo "<td>-</td>";
        echo "<td class='error'>Needs Creation</td>";
    }
    echo "</tr>";
}

echo "</table>";
$mysql->close();
echo "</div>";

// Test individual project connections
echo "<div class='section'>";
echo "<h2>3. Project Connection Test</h2>";

$projects = [
    'Thirdsem' => ['conn.php', 'hit3'],
    'Fifthsem' => ['conn.php', 'hit5'],
    'sixsem' => ['conn.php', 'hit6'],
    'Seventhsem' => ['connection.php', 'hit4'],
    'feedback' => ['connection.php', 'login'],
    'vote' => ['connection.php', 'vote2real']
];

echo "<table>";
echo "<tr><th>Project</th><th>Connection File</th><th>Database</th><th>Status</th><th>Issue</th></tr>";

foreach ($projects as $project => $config) {
    $conn_file = $config[0];
    $database = $config[1];
    $file_path = "$project/$conn_file";
    
    echo "<tr>";
    echo "<td>$project</td>";
    echo "<td>$conn_file</td>";
    echo "<td>$database</td>";
    
    if (file_exists($file_path)) {
        // Test connection by including the file
        $old_error_reporting = error_reporting(0);
        
        try {
            ob_start();
            include($file_path);
            $output = ob_get_clean();
            
            if (isset($conn) && $conn) {
                echo "<td class='success'>✅ Connected</td>";
                echo "<td>-</td>";
                
                // Close connection if it's mysqli
                if ($conn instanceof mysqli) {
                    $conn->close();
                }
            } else {
                echo "<td class='error'>❌ Failed</td>";
                echo "<td>Connection object not created</td>";
            }
        } catch (Exception $e) {
            echo "<td class='error'>❌ Error</td>";
            echo "<td>" . $e->getMessage() . "</td>";
        }
        
        error_reporting($old_error_reporting);
    } else {
        echo "<td class='error'>❌ File Missing</td>";
        echo "<td>Connection file not found</td>";
    }
    
    echo "</tr>";
}

echo "</table>";
echo "</div>";

// Check table structures
echo "<div class='section'>";
echo "<h2>4. Table Structure Verification</h2>";

$db_tables = [
    'hit3' => ['coa', 'dbms', 'de', 'dsa', 'ee', 'la', 'logininfo', 'studentfeedback', 'syllabus'],
    'hit4' => ['as_subject', 'pj_subject', 'skd_subject', 'ss_subject', 'logininfo', 'studentfeedback', 'syllabus'],
    'hit5' => ['dbms', 'coa', 'dcn', 'daa', 'logininfo', 'studentfeedback', 'syllabus'],
    'hit6' => ['os', 'se', 'java', 'logininfo', 'studentfeedback', 'syllabus'],
    'login' => ['admin_login', 'students', 'feedback_categories', 'feedback_responses'],
    'vote2real' => ['users', 'votes']
];

foreach ($db_tables as $db => $tables) {
    echo "<h3>Database: $db</h3>";
    
    $mysql = new mysqli("localhost", "root", "", $db);
    if ($mysql->connect_error) {
        echo "<p class='error'>Cannot connect to $db: " . $mysql->connect_error . "</p>";
        continue;
    }
    
    echo "<table>";
    echo "<tr><th>Table</th><th>Status</th><th>Records</th></tr>";
    
    foreach ($tables as $table) {
        echo "<tr>";
        echo "<td>$table</td>";
        
        $result = $mysql->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<td class='success'>✅ Exists</td>";
            
            // Count records
            $count_result = $mysql->query("SELECT COUNT(*) as count FROM `$table`");
            if ($count_result) {
                $count = $count_result->fetch_assoc()['count'];
                echo "<td>$count</td>";
            } else {
                echo "<td class='error'>Error counting</td>";  
            }
        } else {
            echo "<td class='error'>❌ Missing</td>";
            echo "<td>-</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    $mysql->close();
}
echo "</div>";

// Provide fix recommendations
echo "<div class='section'>";
echo "<h2>5. Recommended Fixes</h2>";
echo "<div class='info'>";
echo "<h3>If you're experiencing issues:</h3>";
echo "<ol>";
echo "<li><strong>XAMPP Services:</strong> Ensure Apache and MySQL are running in XAMPP Control Panel</li>";
echo "<li><strong>Missing Databases:</strong> Run the setup scripts to recreate databases</li>";
echo "<li><strong>Missing Tables:</strong> Import the SQL files to restore table structures</li>";
echo "<li><strong>Connection Errors:</strong> Check if MySQL port 3306 is available</li>";
echo "<li><strong>Permission Issues:</strong> Verify MySQL user permissions</li>";
echo "</ol>";
echo "</div>";

echo "<h3>Quick Fix Actions:</h3>";
echo "<a href='setup_databases.sql' class='fix-button'>Download Database Setup Script</a> ";
echo "<a href='setup_semester_tables.sql' class='fix-button'>Download Table Setup Script</a> ";
echo "<a href='test_connections_clean.php' class='fix-button'>Test Connections</a>";
echo "</div>";

// Service status check
echo "<div class='section'>";
echo "<h2>6. System Information</h2>";
echo "<table>";
echo "<tr><th>Component</th><th>Value</th></tr>";
echo "<tr><td>PHP Version</td><td>" . PHP_VERSION . "</td></tr>";
echo "<tr><td>MySQL Extension</td><td>" . (extension_loaded('mysqli') ? '✅ Loaded' : '❌ Not Loaded') . "</td></tr>";
echo "<tr><td>Current Time</td><td>" . date('Y-m-d H:i:s') . "</td></tr>";
echo "<tr><td>Document Root</td><td>" . $_SERVER['DOCUMENT_ROOT'] . "</td></tr>";
echo "</table>";
echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='main_index.php' style='background: #2196F3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>← Back to Main Portal</a>";
echo "</div>";

echo "</div></body></html>";
?>
