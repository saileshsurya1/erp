<?php
$filename = 'emp_attendance_dwnld.csv';
 header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../auth.php');
    require_once('../config.php');
    
    $file = fopen($filename, 'w');
    
    
    $column_headers = array("Sl. No.","Employee Name","Date","Location","In Time","Out Time","Bio Timing","Duty No.","Over Time","Total Time","Shift");

    fputcsv($file, $column_headers);

    $viewid = $_REQUEST['unique_id'];                      
    $query = "SELECT y.*, a.`fullname`, d.`lname`  FROM `hr_location` d, `mstr_emp` a, `hr_mnuf_attendance_report` y WHERE y.`mstr_id` = a.`id` AND y.`l_id` = d.`id` AND y.`unique_id` = '$viewid'"; 

    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

          
                $first_date = $fetch->pdate;
                                 $emp_id = $fetch->mstr_id;
                                 $loc1 = $fetch->l_id;
                                 $year = date('Y', strtotime($fetch->pdate));
                                 $ftch = mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` = '$first_date' AND `status`='1' ORDER BY `id` ASC");

                                 $ftchtm = mysqli_query($con,"SELECT `in_time` FROM `hr_timing` WHERE `office`='$loc1' AND dated < '$first_date' ORDER BY `dated` DESC LIMIT 1");
                              $ftchtmrs = mysqli_fetch_object($ftchtm);
                              $mstrin = $ftchtmrs->in_time;
                              $mstrin2 = date("H:i:s", strtotime($mstrin));
                              $row = mysqli_fetch_array($ftch);
                              if ($row["f_in_time"] !="0000-00-00 00:00:00") {
                                  $fptm = $row["f_in_time"];
                                  $oin = date("H:i:s", strtotime($fptm));
                                  
                              } elseif ($row["p_in_time"] != "00:00:00" &&$row["p_in_time"] == $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] > $mstrin2) {

                                  $chkod = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE `p_name` = '$emp_id' AND `od_status`='Approved' AND ((`od_type`='Onduty' AND date(`intime`)='$first_date' AND `ofc_intime`='Before') OR (`od_type`='Outstation Duty' AND date(`outtime`)='$first_date' AND `ofc_outtime`='Before'))");
                                  $chkodrw = mysqli_num_rows($chkod);
                                  if ($chkodrw > 0) {
                                      $oin = $mstrin2;
                                      
                                  } else {
                                      $ptm = $row["p_in_time"];
                                      $oin = date("H:i:s",strtotime($ptm));
                                      
                                  }
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] < $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] == $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] > $mstrin2) {
                                  $chkodmin = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_intime`='Before' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                  $chkodminrw = mysqli_num_rows($chkodmin);
                                  if ($chkodminrw > 0) {
                                      $oin = $mstrin2;
                                      
                                  } else {
                                      $mtm = $row["m_in_time"];
                                      $oin = date("H:i:s",strtotime($mtm));
                                      
                                  }
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] < $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  
                              } elseif ($row["f_in_time"] =="0000-00-00 00:00:00" && $row["p_in_time"] == "00:00:00" && $row["m_in_time"] == "00:00:00") {
                                  $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                  $onodexist2 = mysqli_query($con,"SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)='$first_date' AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND TIME(p.`outtime`)>(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND TIME(p.`outtime`)<(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");                              
                                  $onodexistrw = mysqli_num_rows($onodexist);
                                  $onodexist2rw = mysqli_num_rows($onodexist2);
                                  if ($onodexistrw > 0 || $onodexist2rw > 0) {
                                      $oin = $mstrin2;
                                      
                                  } else {
                                      $oin = "00:00:00";
                                     
                                  }
                              } else {
                                  $oin = "00:00:00";
                                 
                              }

                              $ftchotm = mysqli_query($con,"SELECT `out_time` FROM `hr_timing` WHERE `office`='$loc1' ORDER BY `id` DESC LIMIT 1");
                                  $ftchotmrs = mysqli_fetch_object($ftchotm);
                                  $mstrout = $ftchotmrs->out_time;
                                  $mstrout2 = date("H:i:s", strtotime($mstrout));
                                  if ($row["in_app_status"] == "1" || $row["in_app_status"] == "3") {
                                      if ($row["f_out_time"] != "0000-00-00 00:00:00") {
                                          $fotm = $row["f_out_time"];
                                          $oout = date("H:i:s", strtotime($fotm));
                                         
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] < $mstrout2) {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`outtime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                             
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                              
                                          }
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] > $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] == $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] < $mstrout2 && $row["out_app_status"] == "3") {
                                          $chkodmout = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodmoutrw = mysqli_num_rows($chkodmout);
                                          if ($chkodmoutrw > 0) {
                                              $oout = $mstrout2;
                                              
                                          } else {
                                              $motm = $row["m_out_time"];
                                              $oout = date("H:i:s", strtotime($motm));
                                              
                                          }
                                          
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] > $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          
                                      } elseif ($row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`intime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                              
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                             
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          
                                      }
                                  } else {
                                      if ($row["f_out_time"] == "0000-00-00 00:00:00" && $row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                          $onodexistrw = mysqli_num_rows($onodexist);
                                          if ($onodexistrw > 0) {
                                              $oout = $mstrout2;
                                              
                                          } else {
                                              $oout = "00:00:00";
                                              
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          
                                      }
                                    }
                                      if($row['duration'] == '')
                                                    {
                                                      $duration = '0Hrs 0Min';
                                                    }else{
                                                      $duration = $row['duration'];
                                                    }
          

           

            
        $data = array(
            $i,
            $fetch->fullname,
            $fetch->pdate,
            $fetch->lname,
            $oin,
            $oout,
            $duration,
            $fetch->duty_no,
            $fetch->over_time,
            $fetch->total_time,
            $fetch->shift
            
            

        );
   
   
        fputcsv($file, $data);  
        $i++;
    }
}
    fclose($file);
   
    readfile($filename);
    unlink($filename);
    exit();
?>
