<?php  
                         include 'connection.php';
                        global $total;
                        $sql = "SELECT SUM(one) as `sums` FROM `studentfeedback` ";
                        $result = mysqli_query($conn, $sql);
                        $data = mysqli_fetch_array($result);
                         //echo 
                         $sql1 = "SELECT SUM(two) as `sums1` FROM `studentfeedback` ";
                         $result1 = mysqli_query($conn, $sql1);
                         $data1 = mysqli_fetch_array($result1);

                         $sql2 = "SELECT SUM(three) as `sums2` FROM `studentfeedback` ";
                         $result2 = mysqli_query($conn, $sql2);
                         $data2 = mysqli_fetch_array($result2);

                         $sql3 = "SELECT SUM(four) as `sums3` FROM `studentfeedback` ";
                         $result3 = mysqli_query($conn, $sql3);
                         $data3 = mysqli_fetch_array($result3);

                         $sql4 = "SELECT SUM(five) as `sums4` FROM `studentfeedback` ";
                         $result4 = mysqli_query($conn, $sql4);
                         $data4 = mysqli_fetch_array($result4);

                         $sql5 = "SELECT SUM(six) as `sums5` FROM `studentfeedback` ";
                         $result5 = mysqli_query($conn, $sql5);
                         $data5 = mysqli_fetch_array($result5);

                         $sql6 = "SELECT SUM(seven) as `sums6` FROM `studentfeedback` ";
                         $result6 = mysqli_query($conn, $sql6);
                         $data6 = mysqli_fetch_array($result6);

                         $sql7 = "SELECT SUM(eight) as `sums7` FROM `studentfeedback` ";
                         $result7 = mysqli_query($conn, $sql7);
                         $data7 = mysqli_fetch_array($result7);

                         $sql8 = "SELECT SUM(nine) as `sums8` FROM `studentfeedback` ";
                         $result8 = mysqli_query($conn, $sql8);
                         $data8 = mysqli_fetch_array($result8);

                         $sql9 = "SELECT SUM(ten) as `sums9` FROM `studentfeedback` ";
                         $result9 = mysqli_query($conn, $sql9);
                         $data9 = mysqli_fetch_array($result9);

                         $sql10 = "SELECT SUM(ek) as `sums10` FROM `studentfeedback` ";
                         $result10 = mysqli_query($conn, $sql10);
                         $data10 = mysqli_fetch_array($result10);

                         $sql11 = "SELECT SUM(do) as `sums11` FROM `studentfeedback` ";
                         $result11 = mysqli_query($conn, $sql11);
                         $data11 = mysqli_fetch_array($result11);

                         $sql12 = "SELECT SUM(tin) as `sums12` FROM `studentfeedback` ";
                         $result12 = mysqli_query($conn, $sql12);
                         $data12 = mysqli_fetch_array($result12);

                         $sql13 = "SELECT SUM(char1) as `sums13` FROM `studentfeedback` ";
                         $result13 = mysqli_query($conn, $sql13);
                         $data13 = mysqli_fetch_array($result13);

                         $sql14 = "SELECT SUM(pach) as `sums14` FROM `studentfeedback` ";
                         $result14 = mysqli_query($conn, $sql14);
                         $data14 = mysqli_fetch_array($result14);

                         $sql15 = "SELECT SUM(choi) as `sums15` FROM `studentfeedback` ";
                         $result15 = mysqli_query($conn, $sql15);
                         $data15 = mysqli_fetch_array($result15);

                         $sql16 = "SELECT SUM(sat) as `sums16` FROM `studentfeedback` ";
                         $result16 = mysqli_query($conn, $sql16);
                         $data16 = mysqli_fetch_array($result16);

                         $totalentry = "SELECT * FROM `studentfeedback` ";
                         $totalvalue = mysqli_query($conn, $totalentry);
                         $entry = mysqli_num_rows( $totalvalue);


                          $total = $data['sums']+$data1['sums1']+$data2['sums2']+$data3['sums3']+$data4['sums4']+$data5['sums5']+$data6['sums6']+$data7['sums7']+$data8['sums8']+$data9['sums9'];
                        
                          $value = round($total/($entry *10),2);

                        
                        ?>