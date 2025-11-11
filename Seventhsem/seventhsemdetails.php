<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location:http://localhost:8082/Seventhsem/");
}
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        .card {
            height: 275px;
            margin-bottom: 50px;
            text-decoration: none;

        }

        h3 {
            color: black;
        }

        .card:hover {


            box-shadow: 10px 10px 10px 10px;
        }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>HALDIA INSTITUTE OF TECHNOLOGY</title>
</head>

<body>
    <div class="container mt-5 mb-3">
        <div class="row">
            <div class="col-md-4 ">
                <a href="asdetails.php">
                    <div class="card p-3 mb-2 ">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-mailchimp"></i> </div>

                            </div>

                        </div>

                        <div class="mt-5 ">
                            <h3 class="heading" style="color:black; ">Machine Learning<br>- Mr. Abhijit Sarkar</h3>
                            <div class="mt-5">

                                <div class="progress">


                                    <div class="progress-bar" role="progressbar" style="width: <?php include "as_admin.php";
                                                                                                echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="mt-3"> <span class="text1"><?php echo $value ?><span class="text2"> out of 5</span></span> </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 ">
                <a href="pjdetails.php">
                    <div class="card p-3 mb-2 ">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-mailchimp"></i> </div>

                            </div>

                        </div>

                        <div class="mt-5 ">
                            <h3 class="heading" style="color:black; ">Block Chain and Cryptocurrency<br>- Mr. Priyatosh Jana</h3>
                            <div class="mt-5">

                                <div class="progress">


                                    <div class="progress-bar" role="progressbar" style="width: <?php include "pj_admin.php";
                                                                                                echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="mt-3"> <span class="text1"><?php echo $value ?><span class="text2"> out of 5</span></span> </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 ">
                <a href="ssdetails.php">
                    <div class="card p-3 mb-2 ">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-mailchimp"></i> </div>

                            </div>

                        </div>

                        <div class="mt-5 ">
                            <h3 class="heading" style="color:black; ">Software Engineering<br>- Dr. Sabyasachi Samanta</h3>
                            <div class="mt-5">

                                <div class="progress">


                                    <div class="progress-bar" role="progressbar" style="width: <?php include "ss_admin.php";
                                                                                                echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="mt-3"> <span class="text1"><?php echo $value ?><span class="text2"> out of 5</span></span> </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 ">
                <a href="skddetails.php">
                    <div class="card p-3 mb-2 ">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-mailchimp"></i> </div>

                            </div>

                        </div>

                        <div class="mt-5 ">
                            <h3 class="heading" style="color:black; ">Project Mangement and Entrepreneurship<br>- Mr. Soumya Kanti Dhara</h3>
                            <div class="mt-5">

                               
                                <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?php include "skd_admin.php";
                                                                                                    echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                <div class="mt-3"> <span class="text1"><?php echo $value ?><span class="text2"> out of 5</span></span> </div>
                                
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
       
            <div class="col-md-4">
                <a href="biodetail.php">
                    <div class="card p-3 mb-2">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-dribbble"></i> </div>

                            </div>

                        </div>
                        <a href="syllabusdetails.php">
                            <div class="mt-5">
                                <h3 class="heading">Students Feedback on Syllabus </h3>
                                <div class="mt-5">
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?php include "syllabus_admin.php";
                                                                                                    echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="mt-3"> <span class="text1"><?php include "syllabus_admin.php";
                                                                            echo $value ?> <span class="text2">out of 5</span></span> </div>
                                </div>
                            </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="feeddetails.php">
                    <div class="card p-3 mb-2">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <div class="icon"> <i class="bx bxl-mailchimp"></i> </div>

                            </div>

                        </div>
                        <div class="mt-5">
                            <h3 class="heading">Students Satisfaction Survey</h3>
                            <div class="mt-5">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php include "feed_admin.php";
                                                                                                echo $total * 2 / $entry ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="mt-3"> <span class="text1"><?php include "feed_admin.php";
                                                                        echo $value ?> <span class="text2">out of 5</span></span> </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>



        </div>

        </a>

    </div>

    </div>

    </div>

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