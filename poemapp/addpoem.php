<?php
$servername="localhost";
$username="root";
$password="";
$dbname="poem";


 $conn=new mysqli($servername,$username,$password,$dbname);

 

 $poemnmae=$_POST['name'];
 $poem=$_POST['poem'];

$quarry="INSERT INTO poem(poet_name,poem) VALUES('$poemnmae','$poem')";

$result=$conn->query($quarry);

if($result==1){
    $respon=array('Status' =>"1" ,'Messege' =>"Sucessfully Insert" );
}
else{
    $respon=array('Status' =>"0" ,'Messege' =>"Unucessfully Insert" );
}

echo json_encode($respon);


?>