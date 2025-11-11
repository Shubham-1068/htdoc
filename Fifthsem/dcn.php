<?php

include 'conn.php';

if (isset($_POST['sub'])) {


  $one = $_POST['fav_language'];
  echo $one;
  $two = $_POST['fav_languag'];
  echo $two;
  $three = $_POST['fav_langua'];
  echo $three;
  $four = $_POST['fav_langu'];
  echo $four;
  $five = $_POST['fav_lang'];
  echo $five;
  $six = $_POST['fav_lan'];
  echo $six;
  $seven = $_POST['fav_la'];
  echo $seven;
  $eight = $_POST['fav_l'];
  echo $eight;
  $nine = $_POST['fav'];
  echo $nine;
  $ten = $_POST['fa'];
  echo number_format($ten);

  $sql =  "INSERT INTO `de` (`id`, `one`, `two`, `three`, `four`, `five`, `six`, `seven`, `eight`, `nine`, `ten`) VALUES (NULL, '$one', '$two', '$three', '$four', '$five', '$six', '$seven', '$eight', '$nine', '$ten');";

  


$result = mysqli_query($conn, $sql);

header("Location:http://localhost/fifthsem/dbms.php");
}

?>
<div class="child" >
      <figure class="snip1515">
   
        <figcaption>
          <h3>Mr. Priyatosh Jana</h3>
          <h4>Assistant professor</h4>
          <p>Subject Taken : Data Communication and Networks</p>

        </figcaption>
      </figure>
    </div>
    <?php 

include "conn.php";
include "datatable.php";


    
    ?>