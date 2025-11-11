<?php  
                         include "connection.php";
                        global $total;
                        $sql = "SELECT SUM(one) as `sums` FROM `sir4` ";
                        $result = mysqli_query($conn, $sql);
                        $data = mysqli_fetch_array($result);

                        $sql1 = "SELECT SUM(two) as `sums1` FROM `sir4` ";
                        $result1 = mysqli_query($conn, $sql1);
                        $data1 = mysqli_fetch_array($result1);
                         //echo 
                     

                         $sql2 = "SELECT SUM(three) as `sums2` FROM `sir4` ";
                         $result2 = mysqli_query($conn, $sql2);
                         $data2 = mysqli_fetch_array($result2);

                         $sql3 = "SELECT SUM(four) as `sums3` FROM `sir4` ";
                         $result3 = mysqli_query($conn, $sql3);
                         $data3 = mysqli_fetch_array($result3);

                         $sql4 = "SELECT SUM(five) as `sums4` FROM `sir4` ";
                         $result4 = mysqli_query($conn, $sql4);
                         $data4 = mysqli_fetch_array($result4);

                         $sql5 = "SELECT SUM(six) as `sums5` FROM `sir4` ";
                         $result5 = mysqli_query($conn, $sql5);
                         $data5 = mysqli_fetch_array($result5);

                         $sql6 = "SELECT SUM(seven) as `sums6` FROM `sir4` ";
                         $result6 = mysqli_query($conn, $sql6);
                         $data6 = mysqli_fetch_array($result6);

                         $sql7 = "SELECT SUM(eight) as `sums7` FROM `sir4` ";
                         $result7 = mysqli_query($conn, $sql7);
                         $data7 = mysqli_fetch_array($result7);

                         $sql8 = "SELECT SUM(nine) as `sums8` FROM `sir4` ";
                         $result8 = mysqli_query($conn, $sql8);
                         $data8 = mysqli_fetch_array($result8);

                         $sql9 = "SELECT SUM(ten) as `sums9` FROM `sir4` ";
                         $result9 = mysqli_query($conn, $sql9);
                         $data9 = mysqli_fetch_array($result9);

                         $totalentry = "SELECT * FROM `sir4` ";
                         $totalvalue = mysqli_query($conn, $totalentry);
                         $entry = mysqli_num_rows( $totalvalue);


                          $total = $data['sums']+$data1['sums1']+$data2['sums2']+$data3['sums3']+$data4['sums4']+$data5['sums5']+$data6['sums6']+$data7['sums7']+$data8['sums8']+$data9['sums9'];
                        
                          $value = round($total/($entry *10),2);
                          

                        
                        ?>