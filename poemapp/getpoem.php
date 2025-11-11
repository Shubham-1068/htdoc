<?php

$servername="localhost";
$username="root";
$password="";
$dbname="poem";

$conn=new mysqli($servername,$username,$password,$dbname);

$query="SELECT * FROM poem";

$result=$conn->query($query);

$row=$result->fetch_all(MYSQLI_ASSOC);
if(empty($row)){
    $respon=array('Status' =>"1" ,'Messege' =>"Sucessfully Insert",'data'=>$row );
}
else{
    $respon=array('Status' =>"1" ,'Messege' =>"Record Availble",'data'=>$row );
}
echo json_encode($respon);




?>