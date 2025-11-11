<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Feedback System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .semester-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .semester-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .semester-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        
        .semester-card h3 {
            margin-top: 0;
            color: #0056b3;
            font-size: 1.4em;
        }
        
        .semester-card p {
            color: #666;
            margin: 15px 0;
        }
        
        .semester-card a {
            display: inline-block;
            background-color: #0056b3;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }
        
        .semester-card a:hover {
            background-color: #003a75;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #0056b3, #003a75);
            color: white;
            text-align: center;
            padding: 60px 20px;
            margin-bottom: 40px;
        }
        
        .hero-section h1 {
            color: white;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .hero-section p {
            font-size: 1.2em;
            margin-bottom: 0;
        }
        
        .additional-systems {
            margin-top: 50px;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .system-link {
            display: inline-block;
            margin: 10px 15px;
            padding: 12px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        
        .system-link:hover {
            background-color: #1e7e34;
        }
        
        footer {
            margin-top: 80px;
            padding: 20px 0 40px 0;
            background-color: #003a75;
            color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <h1>College Feedback System</h1>
        <p>Share your valuable feedback to help us improve our education quality</p>
    </div>
    
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 30px;">Select Your Semester</h2>
        
        <div class="semester-grid">
            <div class="semester-card">
                <h3>Third Semester</h3>
                <p>Submit feedback for your third semester subjects including DSA, COA, Digital Electronics, and more.</p>
                <a href="Thirdsem/">Access Third Semester</a>
            </div>
            
            <div class="semester-card">
                <h3>Fourth Semester</h3>
                <p>Submit feedback for fourth semester subjects including Mathematics, Object-Oriented Programming, Operating Systems, and more.</p>
                <a href="Fourthsem/">Access Fourth Semester</a>
            </div>
            
            <div class="semester-card">
                <h3>Fifth Semester</h3>
                <p>Provide feedback for fifth semester courses including DBMS, Computer Networks, and other subjects.</p>
                <a href="Fifthsem/">Access Fifth Semester</a>
            </div>
            
            <div class="semester-card">
                <h3>Sixth Semester</h3>
                <p>Share your experience with sixth semester subjects like Operating Systems, Software Engineering, and Java.</p>
                <a href="sixsem/">Access Sixth Semester</a>
            </div>
            
            <div class="semester-card">
                <h3>Seventh Semester</h3>
                <p>Give feedback on advanced subjects including Project Work, System Software, and Skill Development.</p>
                <a href="Seventhsem/">Access Seventh Semester</a>
            </div>
        </div>
        
        <div class="additional-systems">
            <h3 style="text-align: center; margin-bottom: 20px;">Additional Systems</h3>
            <div style="text-align: center;">
                <a href="feedback/" class="system-link">General Feedback System</a>
                <a href="vote/" class="system-link">Voting System</a>
                <a href="admin_panel.php" class="system-link" style="background-color: #dc3545;">Admin Panel</a>
                <a href="test_connections_clean.php" class="system-link">System Status</a>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> College Feedback System. All rights reserved.</p>
        <p>Designed for educational excellence and continuous improvement.</p>
    </footer>
</body>
</html>
