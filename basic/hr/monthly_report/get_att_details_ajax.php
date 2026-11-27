<?php
require_once "../../auth.php";
require_once "../../config.php";
include_once "attendance_function.php";
date_default_timezone_set("Asia/Kolkata");

?>
<?php
  $d = cal_days_in_month(CAL_GREGORIAN, $_POST["month"], $_POST["year"]);
  $yr = $_POST["year"];
  $mnth = $_POST["month"];
  $montharray = [$yr, $mnth];
  $yrmonth = implode("-", $montharray);
  $mnthnm = date("F", strtotime($yrmonth));
  $msdt = date("Y-m-01", strtotime($yrmonth));
  $mldt = date("Y-m-t", strtotime($yrmonth));
  $orgntn = $_POST["orgntn"];
  $loct = $_POST["emptype"];
  $emp = $_POST["emp"];
  $lid = $_POST["ofcid"];
  $dep = $_POST["deptid"];
  $Processed_by = $_POST["Processed_by"];
  $ep_id = $_POST["ep_id"];
  $search_input_all = $_POST["search_input_all"];
?>



<?php
     $whr = '';
      if($orgntn != "" && $orgntn != 0) {
          $whr .= " AND y.`org_nm` = ".$orgntn;
      }
      if($loct != "") {
          $whr .= " AND x.`loc_type` = '" . $loct . "'";
      }
      if($emp != "") {
          $whr .= " AND m.`fullname` LIKE '%$emp%' ";
      }
      if ($lid != "") {
          $whr .= " AND x.`loc_id` = " . $lid;
      }
      if($dep != "") {
          $whr .= " AND x.`dept` = " . $dep;
      }
      if($Processed_by != "") {
          $whr .= " AND x.`mstr_emp_id` = " . $Processed_by;
      }
      if($ep_id != "") {
          $whr .= " AND y.`employee_id` = '". $ep_id."'";
      }
      if($search_input_all != "") {
          $whr .= " AND (y.`employee_id` LIKE '%" . $search_input_all . "%' OR l.`organisation` LIKE '%" . $search_input_all . "%' OR z.`lname` LIKE '%" . $search_input_all . "%' OR m.`fullname` LIKE '%" . $search_input_all . "%' OR k.`dept_name` LIKE '%" . $search_input_all . "%')";
      }

          
    //************ //---Mandatory Start
    $num = $_REQUEST['num'];
    $rows = $_REQUEST['rows'];
    $rowsdata = explode('|', $rows);
    $start = $rowsdata[2];
    $end = $rowsdata[3];
    $limit = ' LIMIT '.$start.', '.$end; // This $limit variable add in main query for the limited fetched data.
    $start_Num = $start+1;
    
    $sql_count_allreq = mysqli_query($con,"SELECT x.`mstr_emp_id`, x.`srvc_reg_id`, x.`loc_id`, x.`loc_type`, y.`employee_id`, z.`lname`, k.`dept_name`, l.`organisation`, m.`fullname` FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `hr_location` z, `hr_department` k, `prj_organisation` l, `mstr_emp` m WHERE x.`srvc_reg_id` = y.`id` AND x.`loc_id`= z.`id` AND x.`dept` = k.`id` AND y.`org_nm` = l.`id` AND x.`mstr_emp_id`=m.`id` AND (x.`pdate` BETWEEN '$msdt' AND '$mldt') $whr GROUP BY x.`mstr_emp_id` ORDER BY m.fullname");
    $count_all = mysqli_num_rows($sql_count_allreq);

    echo '<input type="hidden" id="count_rows_'.$num.'" value="'.$count_all.'">';

    //************ //---Mandatory End

    $sql_fetchemp = mysqli_query($con, "SELECT x.`mstr_emp_id`,x.`pdate`, x.`srvc_reg_id`, x.`loc_id`, x.`loc_type`, y.`employee_id`, z.`lname`, k.`dept_name`, l.`organisation`, m.`fullname` FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `hr_location` z, `hr_department` k, `prj_organisation` l, `mstr_emp` m WHERE x.`srvc_reg_id` = y.`id` AND x.`loc_id`= z.`id` AND x.`dept` = k.`id` AND y.`org_nm` = l.`id` AND x.`mstr_emp_id`=m.`id` AND (x.`pdate` BETWEEN '$msdt' AND '$mldt') $whr GROUP BY x.`mstr_emp_id` ORDER BY m.fullname $limit");
                            
        $i = $start_Num;
            while ($fetchm = mysqli_fetch_object($sql_fetchemp))
              { ?>            
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchm->fullname; ?></td>
                        <td><?php echo $fetchm->employee_id; ?></td>
                        <td><?php echo $fetchm->organisation; ?></td>
                        <td><?php echo $fetchm->lname; ?></td>
                        <td><?php echo $fetchm->loc_type; ?></td>
                        <td><?php echo $fetchm->dept_name; ?></td>
                        <td><?php echo date('Y', strtotime($fetchm->pdate)); ?></td>
                        <td><?php echo date('F', strtotime($fetchm->pdate)); ?></td>
                           <?php                           
                              for ($j = 1;$j <= $d;$j++){
                                  $newDate = $yr . "-" . $mnth . "-" . $j;
                                //   echo 'newDate :- '.$newDate.'---'.$yr.'---'.$fetchm->loc_id.'---'.$fetchm->loc_type.'---'.$fetchm->mstr_emp_id.', ';
                                  
                                //   $newDate = var_dump($newDate);
                                //   $yr = var_dump($yr);
                                //   $loc_type = var_dump($fetchm->loc_type);
                                  
                                // function attStatus($con, $newDate, $year, $loc_id, $loc_type, $emp_id) {
                                //     return $newDate.', '.$year.', '.$loc_id.', '.$loc_type.', '.$emp_id;
                                // }
                                  
                                $status = attStatus($con, $newDate, $yr, $fetchm->loc_id, $fetchm->loc_type, $fetchm->mstr_emp_id);
                                //   print_r($status);
                                //   exit();
                                //   echo 'status :- '.$status;
                                  // $status = attStatus($con, "2023-12-01", 2023, 16, "project", 582);
                                  // $status = "P";
                                  
                                 
                                    $status == "P" ? "one" : ($status == "A" ? "two" : ($status == "s" ? "three" : ($status == "H" ? "four" : ($status == "AHD" ? "four" : ($status == "OD" ? "four" : ($status == "ON OD" ? "four" : ($status == "OFF OD" ? "four" : ($status == "FL" ? "four" : ($status == "HL" ? "four" : ($status == "H" ? "four" : ($status == "HD" ? "four" : ($status == "FHD" ? "four" : ($status == "SHD" ? "four" : "false")))))))))))));
                                  
                                        if ($status['status'][0]!='S') {
                                          if (isset($status['status'][1]) && $status['status'][1]!='') {
                                              echo '<td style="background-color:#ebeeef; '.$clr.'">' . $status['status'][1] . "</td>";
                                          }else{
                                              echo '<td style="background-color:#ebeeef; '.$clr.'">' . $status['status'][0] . "</td>";
                                          }
                                        }else{
                                          if (isset($status['status'][1]) && $status['status'][1]!='') {
                                              echo '<td style="background-color:#ebeeef; '.$clr.'">' . $status['status'][1] . "</td>";
                                          }else{
                                              echo '<td style="background-color:#ebeeef; '.$clr.'">' . $status['status'][0] . "</td>";
                                          }
                                        }        
                              }
                              $present = [];
                              $present = attendanceComponents($con, $msdt, $mldt, $fetchm->mstr_emp_id, $yr);
                              
                            ?>
                        <td><?php echo $ttlpresent = $present[0]; ?></td>
                        <td><?php echo $ttlabsent = $present[1]; ?></td>
                        <td><?php echo $offday = $present[2]; ?></td>
                        <td><?php echo $od = $present[3]; ?></td>
                        <td>
                            <?php 
                              if ($offday > 0 && ($ttlpresent > 0 || $present[4] == $od || ($present[4] != $od && $od > 2))){
                                  //---------Here we calculate total in report phase by adding total present,total absent and total off days.
                                  $totalrpt = $ttlpresent + $ttlabsent + $offday + $od;
                                  echo $totalrpt;
                              }else{
                                  echo $totalrpt = 0;
                              } 
                            ?>
                        </td>
                        <td>
                            <?php
                              $ftchflrw = TotalFullLeave($con, $fetchm->mstr_emp_id, $msdt, $mldt);
                              if ($ftchflrw > 0){
                                echo $fl = $ftchflrw * 1;
                              }else{
                                echo $fl = 0;
                              }
                            ?>
                        </td>
                        <td>
                            <?php
                              $ftchhlrw = TotalHalfLeave($con, $fetchm->mstr_emp_id, $msdt, $mldt);
                              if ($ftchhlrw > 0){
                                echo $hl = $ftchhlrw * 0.5;
                              }else{
                                echo $hl = 0;
                              }
                            ?>
                        </td>
                        <td><?php echo $ap = $ttlpresent + $offday + $od - $hl; ?></td>
                        <td><?php echo $ab = $totalrpt - $ap; ?></td>
                        <td>
                            <?php
                              $latecome = Totallatecome($con, $fetchm->loc_id, $fetchm->mstr_emp_id, $msdt, $mldt, $yr);
                              $earlygo = Totalearlygo($con, $fetchm->loc_id, $fetchm->mstr_emp_id, $msdt, $mldt, $yr);
                              if ($latecome[6] - 1 < 0){
                                  $lc = 0;
                              }else{
                                  $lc = $latecome[6] - 1;
                              }if ($earlygo[6] - 1 < 0){
                                  $rrlygo = 0;
                              }else{
                                  $rrlygo = $earlygo[6] - 1;
                              }

                              $ldc = $lc + $rrlygo;
                              if ($ldc > 0){
                                  $ld = $ldc * 0.5;
                              }else{
                                  $ld = 0;
                              } //Fetching ao if present in draft..
                              $unique_id = $fetchm->loc_id . "-" . $fetchm->loc_type . "-" . $yr . "-" . $mnth;
                              $ftchdrftao = mysqli_query($con, "SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$fetchm->mstr_emp_id'");
                              $ftchdrftaorw = mysqli_num_rows($ftchdrftao);
                              $ftchdrftaors = mysqli_fetch_object($ftchdrftao);
                              if ($ftchdrftaorw > 0){
                                $ao = $ftchdrftaors->ao;
                              }else{
                                $ao = 0;
                              } //Fetching ao if present in draft endssss.. //$srvc_reg = $ftchloc_tprs->srvc_reg_id;
                              //Fetch joining date...
                              $ftchjoindt = mysqli_query($con, "SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id`='$fetchm->srvc_reg_id'");
                              $doj = mysqli_fetch_object($ftchjoindt);
                              $a = date("Y-m-d", strtotime($doj->date_of_joining . "+90 days")); //echo '<td class="ladjustmentc'.$sl.'">'.$srvc_reg.'-'.$mstr_id.'-'.$msdt.'-'.$mldt.'-'.$a.'</td>';
                              $lvbldata = lvdetails($con, $fetchm->srvc_reg_id, $fetchm->mstr_emp_id, $msdt, $mldt, $a, $fl, $hl);
                              //actual leave balance...
                              if ($lvbldata[0] > 0){
                                $lvblncactal = $lvbldata[0];
                              }else{
                                $lvblncactal = 0;
                              }
                              $leavedatarw = $lvbldata[0]; //Condition for leave start date.....
                              if (($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt)){
                                $lvopblf = $lvblncactal + $ao - $ld;
                                  if ($lvopblf < 0){
                                    $lvopbl = 0; //This value should deduct from present days.
                                    $pdmns = $lvopblf;
                                  }else{
                                    $lvopbl = $lvopblf;
                                    $pdmns = 0;
                                  }
                                  //Leave adjust in fst half....
                                  $lvadjustfsthlf = $lvopbl - $lvbldata[1]; ///.....................................
                                  if ($lvadjustfsthlf == 0)
                                  {
                                      $restcl = 0;
                                      $lvadjustfsthlf = $lvbldata[1];
                                      $lvnotadjust = 0;
                                  }elseif ($lvadjustfsthlf > 0){
                                      $restcl = $lvadjustfsthlf;
                                      $lvadjustfsthlf = $lvbldata[1];
                                      $lvnotadjust = 0;
                                  }elseif ($lvadjustfsthlf < 0){
                                      $restcl = 0;
                                      $lvadjustfsthlf = $lvbldata[1] + $lvadjustfsthlf;
                                      $lvnotadjust = $lvbldata[1] - $lvadjustfsthlf;
                                  } //Leave balance on leave start date..
                                  $lvblonlvsdt = $restcl + $lvbldata[3] + $lvbldata[2];
                                  $lb = $lvblonlvsdt; //Month closing report for lvbl...
                                  $lvcbrpt = $lvblonlvsdt - $lvbldata[4];
                                  //Leave closing.......
                                  if ($lvcbrpt > 0){
                                      $lvclbl = $lvcbrpt;
                                  }else{
                                      $lvclbl = 0;
                                  }
                                  //Opening balance....
                                  if ($lvblonlvsdt > 0){
                                      $lvbl = $lvblonlvsdt;
                                  }else{
                                      $lvbl = 0;
                                  }
                                  //Leave adjust.......
                                  $lvadjust = $lvadjustfsthlf + $lvbldata[4];
                              }else{
                                  $lvopblf = $lvblncactal + $ao - $ld;
                                  if ($lvopblf < 0){
                                      $lb = 0; //This value should deduct from present days.
                                      $pdmns = $lvopblf;
                                  }else{
                                      $lb = $lvopblf;
                                      $pdmns = 0;
                                  }
                                  //Leave Adjustment...
                                  $lacount = $fl + $hl;
                                  if ($lacount < $lb){
                                      $lvadjust = $lacount;
                                  }else{
                                      $lvadjust = $lb;
                                  } //Leave Closing Balance..........
                                  $lvcbrpt = $lb - $lvadjust;
                                  if ($lvcbrpt > 0){
                                      $lvclbl = $lvcbrpt;
                                  }else{
                                      $lvclbl = 0;
                                  }
                              }
                              echo $lvbldata[0];
                            ?>
                        </td>
                        <td><?php echo $lvadjust; ?></td>
                        <td><?php echo $ao; ?></td>
                        <td><?php echo $ld; ?></td>
                        <td><?php
                              $lvcb = $lb - $lvadjust;
                              echo $lvcb; ?>
                        </td>
                        <td><?php if ($pdmns < 0){
                              echo $pd = $ap + $lvadjust + $pdmns;
                            }
                            else
                            {
                              echo $pd = $ap + $lvadjust;
                            } ?>
                        </td>
                    </tr>
            <?php $i++; }  ?>