<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <style>
    @import url(https://fonts.googleapis.com/css?family=Open+sans);
    @import url(https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css);
    @import url(https://fonts.googleapis.com/css?family=Playfair+Display);

    .snip1515 {
      font-family: 'Open Sans', Arial, sans-serif;
      position: relative;


      position: sticky;
      top: 0;
      width: 100%;
      color: #000000;
      text-align: center;
      line-height: 1.4em;
      font-size: 14px;
      box-shadow: none !important;
    }

    .containe {

      margin: 1rem;
      padding: 2rem 2rem;
      text-align: center;

    }


    body {
      align-items: center;

      display: grid;

      place-items: center;

      background: linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.6)), url(image.jpg);

      background-size: 100% 100%;

      background-repeat: no-repeat;
    }

    .snip1515 * {
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
    }

    .snip1515 .profile-image {
      display: inline-block;
      width: 80%;
      z-index: 1;
      position: relative;
      padding: 10px;
      border: 2px solid #e8b563;
    }


    

    
    .snip1515 .profile-image img {
      max-width: 100%;
      vertical-align: top;
    }

    .snip1515 figcaption {
      width: 100%;
      background-color: #F2F2F2;
      color: #555;
      padding: 125px 25px 25px;
      margin-top: -100px;
      display: inline-block;
    }

    .snip1515 h3,
    .snip1515 h4,
    .snip1515 p {
      margin: 0 0 5px;
    }

    .snip1515 h3 {
      font-weight: 600;
      font-size: 1.3em;
      font-family: 'Playfair Display', Arial, sans-serif;
    }

    .snip1515 h4 {
      color: #8c8c8c;
      font-weight: 400;
      letter-spacing: 2px;
    }

    .snip1515 p {
      font-size: 0.9em;
      letter-spacing: 1px;
      opacity: 0.9;
    }

    .snip1515 .icons {
      text-align: center;
      width: 100%;
    }

    .snip1515 i {
      padding: 10px 2px;
      display: inline-block;
      font-size: 18px;
      font-weight: normal;
      color: #e8b563;
      opacity: 0.75;
    }

    .snip1515 i:hover {
      opacity: 1;
      -webkit-transition: all 0.35s ease;
      transition: all 0.35s ease;
    }

    table {


      box-shadow: -1px 12px 12px -6px rgba(0, 0, 0, 0.5);

    }

    table,
    td,
    th {

      padding: 20px;

      border: 1px solid lightgray;

      border-collapse: collapse;

      text-align: center;

      cursor: pointer;

    }

    td {

      font-size: 18px;

    }

    th {

      background-color: blue;
      position: sticky;
      top: 0;

      color: white;

    }

    tr:nth-child(odd) {

      background-color: lightblue;

    }



    tr:nth-child(even) {

      background-color: #ededed;

    }
    input[type=radio] {
    border: 0px;
    width: 100%;
    height: 1em;
}
  </style>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

  <title>Operating System</title>
</head>

<body>

  <div class="containe">
    <div class="child">
      <figure class="snip1515">
   
        <figcaption>
          <h3>Mr. Abhijit Sarkar</h3>
          <h4>Assistant professor</h4>
          <p>Subject Taken : Operating System</p>

        </figcaption>
      </figure>
    </div>
    <div class="child">
      <table>
        <tr>
          <th>Facilities</th>
          <th>Excelent</th>
          <th>Good</th>
          <th>Avarage</th>
          <th>Poor</th>
        </tr>

        <tr>
          <?php

          include 'config.php';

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

            
            $sql =  "INSERT INTO `os` (`id`, `one`, `two`, `three`, `four`, `five`, `six`, `seven`, `eight`, `nine`, `ten`) VALUES (NULL, '$one', '$two', '$three', '$four', '$five', '$six', '$seven', '$eight', '$nine', '$ten');";
    
            


	$result = mysqli_query($conn, $sql);

       header("Location: oops.php");
          }

          ?>



<?php include_once "filee.php" ?>
      </table>

    </div>
  </div>

</body>


</html>
<script>
  $("#btn_submit").on('click',function(e){ //also can use on submit
    e.preventDefault(); //prevent submit
    var jns_srt = $("#i_dok").val();

    swal({
        title: "Are you sure?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes!",
        cancelButtonText: "Cancel",
        closeOnConfirm: true
    }, function () { 
        //I don't know what to write here. 
        });
});
</script>






<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

<!-- Option 2: Separate Popper and Bootstrap JS -->
<!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    -->
</body>

</html>
</html>