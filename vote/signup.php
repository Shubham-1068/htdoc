<?php
include_once "head.php";

?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
        margin-top: 5%;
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

<?php 
if(isset($_POST['submit'])){
    include"connection.php";
    $id=$_POST['id'];

    $name=$_POST['name'];
    $email=$_POST['email'];
    $ph=$_POST['ph'];
    $dob=$_POST['dob'];
    $dob=$_POST['dob'];
    $gen=$_POST['gen'];
    $address=$_POST['address'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $iname=$_FILES['file']['name'];
    $size=$_FILES['file']['size'];
    $tmp_name=$_FILES['file']['tmp_name'];

    if($password!=$cpassword){
        echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script src="js/wrong.js"></script>';
    die();
        

    }
    $sql1="SELECT * FROM `usere` WHERE email='$email';";
    $res=mysqli_query($conn,$sql1);
    if(mysqli_num_rows($res)>0){
        echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script src="js/already.js"></script>';


    
        die();
    }

    $sql2="SELECT * FROM `usere` WHERE id='$id';";
    $res=mysqli_query($conn,$sql2);
    if(mysqli_num_rows($res)>0){
        echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script src="js/already.js"></script>';


    
        die();
    }
    


    $sql="INSERT INTO `usere`(`id`, `name`, `email`, `phone`, `dob`, `gender`, `address`, `password`, `image`, `temp`, `size`) VALUES ('$id','$name','$email','$ph','$dob','$gen','$address','$password','$iname','$tmp_name','$size')";
    $result=mysqli_query($conn,$sql);
    move_uploaded_file($tmp_name,"upload/".$iname);
    echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
    echo '<script src="js/done.js"></script>';





}


?>
<div class="head1">
    <h1>please make Your Choice with sign up</h1> |
</div>
<div class="content">
    <form action="<?php $_SERVER['PHP_SELF'];?>" method="post" enctype="multipart/form-data">
    <i class="fa fa-user"></i>
        <input type="text" name="id" id="" placeholder="Id" required><br>
    <i class="fa fa-users"></i>

        <input type="text" name="name" id="" placeholder="name" required><br>
        <i class="fa fa-envelope"></i>

        <input type="email" name="email" id="" placeholder="Email" required><br>
        <i class="fa fa-phone"></i>
        <input type="text" name="ph" id="" placeholder="Phone number" required><br>
        <i class="fa fa-calendar"></i>
        <input type="date" name="dob" id="" placeholder="date" required><br>
        	
<i class="fa fa-male"></i>
	
<i class="fa fa-female"></i>
        <label for="gen">Gender</label>
        <select name="gen" id="">
        <option value="male">male</option>
        <option value="male">female</option>

        </select><br>
        <i class="fa fa-map-marker"></i>

        <input type="textarea" name="address" id="" placeholder="address" required><br>
        <i class="fa fa-key"></i>


        <input type="password" name="password" id="" placeholder="password" required><br>
        <i class="fa fa-key"></i>
        <input type="password" name="cpassword" id="" placeholder="confirm password" required><br>
        <i class="fa fa-address-card"></i>

        <input type="file" name="file" id=""><br>



        <button type="submit" name="submit">Sign Up</button>
        <p>Already register? <a href="#">log in</a></p>

    </form>
</div>