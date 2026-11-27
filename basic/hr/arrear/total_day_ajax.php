<?php require_once('../../config.php'); ?>
<?php
$year = mysqli_real_escape_string($con, $_POST['year']);
if($year == date("Y")){
                                               echo '<option value="">-- Select Month --</option>';
                                               for ($i = 1; $i < date('m'); $i++) {
                                                   $month = date("F", mktime(0, 0, 0, $i, 10));
                                                    echo "<option value='$i'>$month</option>";
                                                    }
}else{
                                                   echo '<option value="">-- Select Month --</option>';
                                                //   for ($i = 1; $i == 12; $i++) {
                                                //     $time = strtotime(sprintf('%d months', $i));   
                                                //     $label = date('F', $time);   
                                                //     $value = date('n', $time);
                                                //     $value = $i;
                                                //     echo "<option value='$value'>$label</option>";
                                                //     }
                                                for ($x = 1; $x <= 12; $x++){
                                                 $label =  date('F', mktime(0, 0, 0, $x, 10));
                                                    echo "<option value='$x'>$label</option>";
                                                    }
}

// $f_date = date('Y-m-d', strtotime(date("$year-$month")." -1 month"));
// $l_date = date('Y-m-t', strtotime(date("$year-$month")." -1 month"));
//   $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND 
//                                          (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
//                                          $full_leave = mysqli_num_rows($qry_fullday_leave);
                                       
//                                           $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND 
//                                           y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
//                                           $half_leave = mysqli_num_rows($qry_halfday_leave); 
//                                           $half_leave_data = $half_leave * 0.5;
//                                           $total_leave_data = $half_leave_data + $full_leave;
//                                           echo $total_leave_data;
                                           ?>