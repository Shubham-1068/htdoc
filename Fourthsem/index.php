<!DOCTYPE html>
<html>
<head>
	<title>Third Sem</title>

	<link rel="stylesheet" type="text/css" href="css/styles.css">
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
	
	<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
	<img class="wave" src="img/wave.png">
	
	<div class="container">
		<div class="img">
			<img src="img/bg.svg">
		</div>
		<div class="login-content">
			<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
				<img src="img/avatar.svg">
				<h2 class="title">Welcome</h2>
           		<div class="input-div one">
           		   <div class="i">
           		   		<i class="fas fa-user"></i>
           		   </div>
           		   <div class="div">
           		   		<h5>Username</h5>
           		   		<input type="text" class="input" name="user">
           		   </div>
           		</div>
           		<div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fas fa-lock"></i>
           		   </div>
           		   <div class="div">
           		    	<h5>Password</h5>
           		    	<input type="password" class="input" name="password">
            	   </div>
            	</div>
            	<a href="#">Forgot Password?</a>
            	<input type="submit" class="btn" value="Login" name="login">
            </form>
			<?php
            if(isset($_POST['login'])){
                // Use absolute path to ensure inclusion works
                require_once __DIR__ . '/conn.php';

                if(!isset($conn) || !($conn instanceof mysqli)){
                    echo '<div class="error">Database connection failed.</div>';
                } else {
                    $username = trim($_POST['user'] ?? '');
                    $password = $_POST['password'] ?? '';

                    // Prepared statement to avoid SQL injection
                    $stmt = $conn->prepare('SELECT id FROM logininfo WHERE user = ? AND password = ? LIMIT 1');
                    $stmt->bind_param('ss', $username, $password);
                    $stmt->execute();
                    $stmt->store_result();

                    if($stmt->num_rows > 0){
                        session_start();
                        $_SESSION["id"] = "green";
                        header("Location: /Fourthsem/oops.php");
                        exit;
                    } else {
                        echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
                        echo '<script src="js/wrong.js"></script>';
                    }

                    $stmt->close();
                    $conn->close();
                }
            }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="js/main.js"></script>
</body>
</html>
