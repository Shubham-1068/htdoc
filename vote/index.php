<?php 
include"head.php";
?>
<?php 
if(isset($_POST['submit'])){
    include"connection.php";
    $id=$_POST['id'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="SELECT * FROM `usere` WHERE id='$id' AND password='$password';";

    $result=mysqli_query($conn,$sql);
 if(mysqli_num_rows($result)==1){
     $data=mysqli_fetch_assoc($result);
     session_start();
     $_SESSION['idii']=$data['id'];
    //  echo $_SESSION['username'];
    header("Location:http://localhost/vote/vote.php");
 }
 else{
    echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';

   echo '<script src="js/unknown.js"></script>';
 }




}

?>
<style>
    body {
        background-image: url("bkimg/index.jpg");
        background-size: cover;

    }

    .head1 {
        display: flex;
        margin-left: 400px;
        background-color: rgba(0, 0, 0, 0.9);
        width: 865px;
        margin-top: 10%;
    }
    .fa{
        color: green;
    }

    h1 {
        animation-name: head;
        animation-duration: 5s;
        animation-fill-mode: forwards;
        white-space: nowrap;
        overflow: hidden;
        animation-iteration-count: infinite;
        color: green;
        /* text-shadow: 2px 2px  black; */
        font-family: 'Courier New', Courier, monospace;
        text-transform: capitalize;
    }

    @keyframes head {
        0% {
            width: 0ch;
        }

        100% {
            width: 36ch;
        }

    }
    .content{
        margin-left: 400px;

        background-color: rgba(0, 0, 0, 0.9);
        width: 865px;
        text-align: center;
        color: blue;




    }
    .content input{
        color: green;


        background-color: transparent;
        border: none;
        border-bottom: 1px solid green;
        outline: none;
        margin-bottom: 10px;
        width: 330px;
        /* text-transform: capitalize; */

    }
    ::placeholder{
        color: green;
        text-transform: capitalize;



    }
    label{
        color: green;
        margin-right: 200px;


    }
    select{
        color: green;
        background-color: transparent;
        border: 1px solid green;
        outline: none;
        /* margin-left: -70px; */
        text-transform: capitalize;


    }
    button{
        width: 330px;
        background-color: blue;
        outline: none;
        color: while;
    }
</style>




<div class="head1">
    <h1>please make Your Choice with Log In</h1> |
</div>
<div class="content">
    <form action="<?php $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
    <i class="fa fa-user"></i>
        <input type="text" name="id" id="" placeholder="Id" required><br>
    <i class="fa fa-users"></i>

        <input type="text" name="name" id="" placeholder="name" required><br>
        <i class="fa fa-envelope"></i>

        <input type="email" name="email" id="" placeholder="Email" required><br>
    
        
        	

	

        
        <i class="fa fa-key"></i>


        <input type="password" name="password" id="" placeholder="password" required><br>
    
        



        <button type="submit" name="submit">Log In</button>
        <p>New ? <a href="signup.php">Create One</a></p>

    </form>
</div>