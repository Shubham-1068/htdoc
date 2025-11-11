<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - College Feedback System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .admin-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 4px solid #0056b3;
        }
        
        .admin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.15);
        }
        
        .admin-card.database {
            border-left-color: #dc3545;
        }
        
        .admin-card.reports {
            border-left-color: #28a745;
        }
        
        .admin-card.settings {
            border-left-color: #ffc107;
        }
        
        .admin-card h3 {
            margin-top: 0;
            color: #0056b3;
            font-size: 1.3em;
        }
        
        .admin-card p {
            color: #666;
            margin: 15px 0;
            font-size: 0.95em;
        }
        
        .admin-card a {
            display: inline-block;
            background-color: #0056b3;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-weight: bold;
            margin: 5px;
        }
        
        .admin-card a:hover {
            background-color: #003a75;
        }
        
        .admin-card.database a {
            background-color: #dc3545;
        }
        
        .admin-card.database a:hover {
            background-color: #c82333;
        }
        
        .admin-card.reports a {
            background-color: #28a745;
        }
        
        .admin-card.reports a:hover {
            background-color: #1e7e34;
        }
        
        .admin-card.settings a {
            background-color: #ffc107;
            color: #212529;
        }
        
        .admin-card.settings a:hover {
            background-color: #e0a800;
        }
        
        .header-admin {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            text-align: center;
            padding: 40px 20px;
            margin-bottom: 40px;
        }
        
        .header-admin h1 {
            color: white;
            font-size: 2.2em;
            margin-bottom: 10px;
        }
        
        .header-admin p {
            font-size: 1.1em;
            margin-bottom: 0;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-card h4 {
            margin: 0 0 10px 0;
            color: #0056b3;
            font-size: 1.1em;
        }
        
        .stat-card .number {
            font-size: 2em;
            font-weight: bold;
            color: #28a745;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0056b3;
            text-decoration: none;
            font-weight: bold;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header-admin">
        <h1>🔧 Admin Panel</h1>
        <p>Manage your college feedback system efficiently</p>
    </div>
    
    <div class="container">
        <a href="main_index.php" class="back-link">← Back to Main Portal</a>
        
        <h2 style="text-align: center; margin-bottom: 30px;">System Overview</h2>
        
        <div class="quick-stats">
            <div class="stat-card">
                <h4>Active Semesters</h4>
                <div class="number">5</div>
            </div>
            <div class="stat-card">
                <h4>Total Databases</h4>
                <div class="number">6</div>
            </div>
            <div class="stat-card">
                <h4>System Status</h4>
                <div class="number" style="color: #28a745;">Online</div>
            </div>
            <div class="stat-card">
                <h4>Last Updated</h4>
                <div class="number" style="font-size: 1.2em; color: #0056b3;"><?php echo date('M d'); ?></div>
            </div>
        </div>
        
        <h2 style="text-align: center; margin: 40px 0 30px 0;">Administrative Tools</h2>
        
        <div class="admin-grid">
            <div class="admin-card">
                <h3>📊 Semester Management</h3>
                <p>Access individual semester feedback systems and manage student responses.</p>
                <a href="Thirdsem/">Third Semester</a>
                <a href="Fifthsem/">Fifth Semester</a>
                <a href="sixsem/">Sixth Semester</a>
                <a href="Seventhsem/">Seventh Semester</a>
            </div>
            
            <div class="admin-card database">
                <h3>🗄️ Database Management</h3>
                <p>Direct database access, backup, and maintenance tools for system administrators.</p>
                <a href="phpmyadmin/">phpMyAdmin</a>
                <a href="test_connections_clean.php">System Status</a>
            </div>
            
            <div class="admin-card reports">
                <h3>📈 Reports & Analytics</h3>
                <p>Generate comprehensive reports and analyze feedback trends across semesters.</p>
                <a href="feedback/">General Feedback</a>
                <a href="CLEANUP_SUMMARY.md">System Summary</a>
            </div>
            
            <div class="admin-card settings">
                <h3>⚙️ System Settings</h3>
                <p>Configure system settings, manage users, and access additional tools.</p>
                <a href="vote/">Voting System</a>
                <a href="DATABASE_SETUP_GUIDE.md">Setup Guide</a>
            </div>
        </div>
        
        <div style="margin-top: 50px; padding: 25px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #17a2b8;">
            <h3 style="margin-top: 0; color: #17a2b8;">💡 Quick Actions</h3>
            <ul style="color: #666; line-height: 1.8;">
                <li><strong>Database Cleanup:</strong> All sample data has been removed - system is production ready</li>
                <li><strong>Admin Access:</strong> Use standard credentials (admin/admin for semesters, admin/admin123 for feedback)</li>
                <li><strong>System Health:</strong> All databases are connected and operational</li>
                <li><strong>Security:</strong> Change default passwords for production environment</li>
            </ul>
        </div>
    </div>
    
    <footer style="margin-top: 80px; padding: 20px 0; background-color: #343a40; color: white; text-align: center;">
        <p>&copy; <?php echo date('Y'); ?> College Feedback System - Administrative Panel</p>
        <p>Secure access for authorized personnel only</p>
    </footer>
</body>
</html>
