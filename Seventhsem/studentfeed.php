<?php

include 'connection.php';

if (isset($_POST['sub'])) {


  $one = $_POST['fav_language'];
  echo $one;
  $two = $_POST['fav_languag'];
  echo $two;
  $three = $_POST['three'];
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
  $m = $_POST['m'];
  $m1 = $_POST['m1'];
  $m2 = $_POST['m2'];
  $m3 = $_POST['m3'];
  $m4 = $_POST['m4'];
  $m5 = $_POST['m5'];
  $m6 = $_POST['m6'];

  

  
  $sql =  "INSERT INTO `studentfeedback` (`id`, `one`, `two`, `three`, `four`, `five`, `six`, `seven`, `eight`, `nine`, `ten`, `ek`, `do`, `tin`, `char1`, `pach`, `choi`, `sat`) VALUES (NULL ,'$one', '$two', '$three', '$four', '$five', '$six', '$seven', '$eight', '$nine', '$ten',' $m',' $m1',' $m2',' $m3',' $m4',' $m5', '$m6' );";

  


$result = mysqli_query($conn, $sql);

echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';
echo '<script src="js/done.js"></script>';
// sleep(4);
// header("Location: index.php");

echo '<script>window.location.href = "end.php"</script>';

}

?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <script language="javascript" type="text/javascript">
window.history.forward();
  </script>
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
    
      input[type=radio] {
    border: 0px;
    width: 100%;
    height: 1em;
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
  </style>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

  <title>Student Feedback On Syllabus</title>
</head>

<body>

  <div class="containe">
    <div class="child">
      <figure class="snip1515">
   
        <figcaption>
          <h3>Student satisfaction Survey</h3>
          <h4>Haldia Institute Of Technology</h4>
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
      



          <form action="" method="post">

            <td>1. Do you find the curriculum is well designed?</td>

            <td> <input type="radio"  id="html" name="fav_language" value="5" required="required"> </td>
            <td> <input type="radio" id="css" name="fav_language" value="4"> </td>
            <td> <input type="radio" id="css" name="fav_language" value="3"> </td>
            <td> <input type="radio" id="css" name="fav_language" value="2"> </td>

        </tr>

        <tr>

          <td>2. Percentage of use of ICT based teaching?  </td>

          <td> <input type="radio" id="html" name="fav_languag" value="5"   required="required"> </td>
          <td> <input type="radio" id="css" name="fav_languag" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_languag" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_languag" value="2"> </td>



        </tr>

        <tr>
          <td>3. Does the courses conceptually difficult to understand?	 </td>
          <td> <input type="radio" id="html" name="three" value="5"  required="required"> </td>
          <td> <input type="radio" id="css" name="three" value="4"> </td>
          <td> <input type="radio" id="css" name="three" value="3"> </td>
          <td> <input type="radio" id="css" name="three" value="2"> </td>
        </tr>

        <tr>
          <td>4. Does the curriculum have focus on employability?</td>

          <td> <input type="radio" id="html" name="fav_langu" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="fav_langu" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_langu" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_langu" value="2"> </td>

        </tr>

        <tr>

          <td>5. Do you think that the syllabus is adequate for GATE? </td>

          <td> <input type="radio" id="html" name="fav_lang" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="fav_lang" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_lang" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_lang" value="2"> </td>


        </tr>

        <tr>

          <td>6. Do the notices are displayed /communicated in right time? </td>
          <td> <input type="radio" id="html" name="fav_lan" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="fav_lan" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_lan" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_lan" value="2"> </td>

        </tr>

        <tr>

          <td>7. Do you think that the tutorial classes are adequate?</td>
          <td> <input type="radio" id="html" name="fav_la" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="fav_la" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_la" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_la" value="2"> </td>


        </tr>
        
        <tr>

          <td>8. Do you think that the tutorial classes are adequate? </td>
          <td> <input type="radio" id="html" name="fav_l" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="fav_l" value="4"> </td>
          <td> <input type="radio" id="css" name="fav_l" value="3"> </td>
          <td> <input type="radio" id="css" name="fav_l" value="2"> </td>


        </tr>

        <td>9. Are you satisfied with the examination related procedures and timely publications of results?</td>
        <td> <input type="radio" id="html" name="fav" value="5" required="required"> </td>
        <td> <input type="radio" id="css" name="fav" value="4"> </td>
        <td> <input type="radio" id="css" name="fav" value="3"> </td>
        <td> <input type="radio" id="css" name="fav" value="2"> </td>

        </tr>
        <td>10. Are you satisfied with the library (central/departmental) facilities ? </td>
        <td> <input type="radio" id="html" name="fa" value="5" required="required"> </td>
        <td> <input type="radio" id="css" name="fa" value="4"> </td>
        <td> <input type="radio" id="css" name="fa" value="3"> </td>
        <td> <input type="radio" id="css" name="fa" value="2"> </td>

        </tr>

        <tr>

          <td>11. Are you satisfied with the official work related to students' centric documentation ? </td>
          <td> <input type="radio" id="html" name="m" value="5" required="required"> </td>
          <td> <input type="radio" id="css" name="m" value="4"> </td>
          <td> <input type="radio" id="css" name="m" value="3"> </td>
          <td> <input type="radio" id="css" name="m" value="2"> </td>


        </tr>

      </tr>
      <td>12.  Do you think that there is adequate provision for pursuing co-curricular and extra-curricular activities?  </td>
      <td> <input type="radio" id="html" name="m1" value="5" required="required"> </td>
      <td> <input type="radio" id="css" name="m1" value="4"> </td>
      <td> <input type="radio" id="css" name="m1" value="3"> </td>
      <td> <input type="radio" id="css" name="m1" value="2"> </td>

      </tr>

    </tr>
    <td>13. Are you satisfied with the adequacy to games,sports,gym facilities ? </td>
    <td> <input type="radio" id="html" name="m2" value="5" required="required"> </td>
    <td> <input type="radio" id="css" name="m2" value="4"> </td>
    <td> <input type="radio" id="css" name="m2" value="3"> </td>
    <td> <input type="radio" id="css" name="m2" value="2"> </td>

    </tr>

  </tr>
  <td>14. Are you satisfied with the Industrial training/internships/placement related preparatory measures ?</td>
  <td> <input type="radio" id="html" name="m3" value="5" required="required"> </td>
  <td> <input type="radio" id="css" name="m3" value="4"> </td>
  <td> <input type="radio" id="css" name="m3" value="3"> </td>
  <td> <input type="radio" id="css" name="m3" value="2"> </td>

  </tr>

</tr>
<td>15. Are you satisfied with the training and placement activities?</td>
<td> <input type="radio" id="html" name="m4" value="5" required="required"> </td>
<td> <input type="radio" id="css" name="m4" value="4"> </td>
<td> <input type="radio" id="css" name="m4" value="3"> </td>
<td> <input type="radio" id="css" name="m4" value="2"> </td>

</tr>

</tr>
<td>16. Are you satisfied with the campus life and facilities?</td>
<td> <input type="radio" id="html" name="m5" value="5" required="required"> </td>
<td> <input type="radio" id="css" name="m5" value="4"> </td>
<td> <input type="radio" id="css" name="m5" value="3"> </td>
<td> <input type="radio" id="css" name="m5" value="2"> </td>

</tr>

</tr>
<td>17. Are you satisfied with the adequacy to games,sports,gym facilities ?</td>
<td> <input type="radio" id="html" name="m6" value="5" required="required"> </td>
<td> <input type="radio" id="css" name="m6" value="4"> </td>
<td> <input type="radio" id="css" name="m6" value="3"> </td>
<td> <input type="radio" id="css" name="m6" value="2"> </td>

</tr>



        </tr>


   

        <th colspan="5"> <button type="submit" name="sub" class="btn btn-success">SAVE AND FINISH</button>

        </form>
      </table>

    </div>
  </div>

</body>


</html>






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