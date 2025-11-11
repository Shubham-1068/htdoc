&lt;?php
/**
 * Database Connection Test Script
 * Tests all database connections for your PHP projects
 */

echo "&lt;html&gt;&lt;head&gt;&lt;title&gt;Database Connection Test&lt;/title&gt;&lt;/head&gt;&lt;body&gt;";
echo "&lt;h1&gt;Database Connection Test Results&lt;/h1&gt;";
echo "&lt;style&gt;
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { background: #f0f0f0; padding: 10px; margin: 10px 0; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
&lt;/style&gt;";

$databases = [
    'login' =&gt; 'Feedback System Database',
    'vote2real' =&gt; 'Voting System Database', 
    'hit3' =&gt; 'Third Semester Database',
    'hit4' =&gt; 'Seventh Semester Database',
    'hit5' =&gt; 'Fifth Semester Database',
    'hit6' =&gt; 'Sixth Semester Database'
];

$host = 'localhost';
$username = 'root';
$password = '';

echo "&lt;table&gt;";
echo "&lt;tr&gt;&lt;th&gt;Database&lt;/th&gt;&lt;th&gt;Description&lt;/th&gt;&lt;th&gt;Status&lt;/th&gt;&lt;th&gt;Tables Count&lt;/th&gt;&lt;/tr&gt;";

foreach ($databases as $db_name =&gt; $description) {
    echo "&lt;tr&gt;";
    echo "&lt;td&gt;$db_name&lt;/td&gt;";
    echo "&lt;td&gt;$description&lt;/td&gt;";
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
        $pdo-&gt;setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Count tables
        $stmt = $pdo-&gt;query("SHOW TABLES");
        $table_count = $stmt-&gt;rowCount();
        
        echo "&lt;td class='success'&gt;✓ Connected&lt;/td&gt;";
        echo "&lt;td&gt;$table_count tables&lt;/td&gt;";
        
    } catch (PDOException $e) {
        echo "&lt;td class='error'&gt;✗ Failed: " . $e-&gt;getMessage() . "&lt;/td&gt;";
        echo "&lt;td&gt;-&lt;/td&gt;";
    }
    
    echo "&lt;/tr&gt;";
}

echo "&lt;/table&gt;";

// Test specific project connection files
echo "&lt;h2&gt;Project Connection Files Test&lt;/h2&gt;";

$connection_tests = [
    'feedback/connection.php' =&gt; 'Feedback System',
    'vote/connection.php' =&gt; 'Voting System',
    'Thirdsem/conn.php' =&gt; 'Third Semester',
    'Fifthsem/conn.php' =&gt; 'Fifth Semester', 
    'sixsem/conn.php' =&gt; 'Sixth Semester',
    'Seventhsem/connection.php' =&gt; 'Seventh Semester'
];

echo "&lt;table&gt;";
echo "&lt;tr&gt;&lt;th&gt;Connection File&lt;/th&gt;&lt;th&gt;Project&lt;/th&gt;&lt;th&gt;Status&lt;/th&gt;&lt;/tr&gt;";

foreach ($connection_tests as $file =&gt; $project) {
    echo "&lt;tr&gt;";
    echo "&lt;td&gt;$file&lt;/td&gt;";
    echo "&lt;td&gt;$project&lt;/td&gt;";
    
    if (file_exists($file)) {
        echo "&lt;td class='success'&gt;✓ File exists&lt;/td&gt;";
    } else {
        echo "&lt;td class='error'&gt;✗ File not found&lt;/td&gt;";
    }
    
    echo "&lt;/tr&gt;";
}

echo "&lt;/table&gt;";

// Show project URLs
echo "&lt;h2&gt;Your Project URLs&lt;/h2&gt;";
echo "&lt;div class='info'&gt;";
echo "&lt;p&gt;Once XAMPP Apache is running, you can access your projects at:&lt;/p&gt;";
echo "&lt;ul&gt;";
echo "&lt;li&gt;&lt;a href='feedback/' target='_blank'&gt;Main Feedback System&lt;/a&gt; - http://localhost/feedback/&lt;/li&gt;";
echo "&lt;li&gt;&lt;a href='vote/' target='_blank'&gt;Voting System&lt;/a&gt; - http://localhost/vote/&lt;/li&gt;";
echo "&lt;li&gt;&lt;a href='Thirdsem/' target='_blank'&gt;Third Semester&lt;/a&gt; - http://localhost/Thirdsem/&lt;/li&gt;";
echo "&lt;li&gt;&lt;a href='Fifthsem/' target='_blank'&gt;Fifth Semester&lt;/a&gt; - http://localhost/Fifthsem/&lt;/li&gt;";
echo "&lt;li&gt;&lt;a href='sixsem/' target='_blank'&gt;Sixth Semester&lt;/a&gt; - http://localhost/sixsem/&lt;/li&gt;";
echo "&lt;li&gt;&lt;a href='Seventhsem/' target='_blank'&gt;Seventh Semester&lt;/a&gt; - http://localhost/Seventhsem/&lt;/li&gt;";
echo "&lt;/ul&gt;";
echo "&lt;/div&gt;";

echo "&lt;h2&gt;Admin Credentials&lt;/h2&gt;";
echo "&lt;div class='info'&gt;";
echo "&lt;p&gt;&lt;strong&gt;For Semester Systems:&lt;/strong&gt; admin/admin or adminhod/adminhod&lt;/p&gt;";
echo "&lt;p&gt;&lt;strong&gt;For Feedback System:&lt;/strong&gt; admin/admin123 or adminhod/adminhod123&lt;/p&gt;";
echo "&lt;p&gt;&lt;strong&gt;For Voting System:&lt;/strong&gt; admin@vote.com/admin123&lt;/p&gt;";
echo "&lt;/div&gt;";

echo "&lt;p&gt;&lt;a href='phpmyadmin/' target='_blank'&gt;Access phpMyAdmin&lt;/a&gt; to manage databases&lt;/p&gt;";
echo "&lt;/body&gt;&lt;/html&gt;";
?&gt;
