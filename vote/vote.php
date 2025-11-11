<?php 
session_start();
if(!isset($_SESSION['idii'])){
    header("Location:http://localhost/vote/");
    

}

?>

<style>
body{
    background-color: red;
}
</style>