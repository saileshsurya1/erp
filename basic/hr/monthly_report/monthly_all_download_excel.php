<?php 
$filename = "Monthly_attendance_report.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
require_once "attendance_function.php"; 
date_default_timezone_set("Asia/Calcutta");
?>
<?php 
  error_reporting(E_ALL);
  $file = fopen($filename,"w");

      $d = cal_days_in_month(CAL_GREGORIAN, $_GET["month"], $_GET["year"]);
      $yr = $_GET["year"];
      $mnth = $_GET["month"];
      $montharray = [$yr, $mnth];
      $yrmonth = implode("-", $montharray);
      $mnthnm = date("F", strtotime($yrmonth));
      $msdt = date("Y-m-01", strtotime($yrmonth));
      $mldt = date("Y-m-t", strtotime($yrmonth));
      $orgntn = $_GET["orgntn"];
      $loct = $_GET["emptype"];
      $emp = $_GET["emp"];
      $lid = $_GET["ofcid"];
      $dep = $_GET["deptid"];
      $Processed_by = $_GET["Processed_by"];
      $ep_id = $_GET["ep_id"];
      $search_input_all = $_GET["search_input_all"];

      // echo $d."*---*".$yr."*---*".$mnth."*---*".$mldt."*---*".$mldt;exit();

      $basicdtls = ["SL. NO", "EMPLOYEE NAME", "EMP ID", "ORGANISATION", "LOCATION","LOCATION TYPE", "DEPARTMENT","YEAR","MONTH",];
         for($i = 1;$i <= $d;$i++){
            $monthdays[] = "DAY " . $i;
          }
       $attdtls = ["PRESENT", "ABSENT", "OFF DAYS", "OD", "TOTAL", "FL", "HL", "AP", "AB", "LV BALANCE", "LA", "AO", "LD", "LCB", "PRESENT DAYS", ];

  $lineData = array_merge($basicdtls, $monthdays,$attdtls);

 fputcsv($file,$lineData);

if(isset($_GET['year'])) {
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

      $query ="SELECT x.`mstr_emp_id`,x.`pdate`, x.`srvc_reg_id`, x.`loc_id`, x.`loc_type`, y.`employee_id`, z.`lname`, k.`dept_name`, l.`organisation`, m.`fullname` FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `hr_location` z, `hr_department` k, `prj_organisation` l, `mstr_emp` m WHERE x.`srvc_reg_id` = y.`id` AND x.`loc_id`= z.`id` AND x.`dept` = k.`id` AND y.`org_nm` = l.`id` AND x.`mstr_emp_id`=m.`id` AND (x.`pdate` BETWEEN '$msdt' AND '$mldt') $whr GROUP BY x.`mstr_emp_id` ORDER BY m.fullname";
       
  
      $result = mysqli_query($con, $query);
          $i=1;
          while ($fetch = mysqli_fetch_object($result)) {

                  $Sl_no = $i++;
                  $Name = $fetch->fullname;;
                  $Emp_Id = $fetch->employee_id;
                  $Organisation = $fetch->organisation;
                  $Location = $fetch->lname;
                  $Loc_type = $fetch->loc_type;
                  $dep = $fetch->dept_name;
                  $year = date('Y', strtotime($fetch->pdate));
                  $month = date('F', strtotime($fetch->pdate));


              $basicdtls_data =[$Sl_no,$Name,$Emp_Id,$Organisation,$Location,$Loc_type,$dep,$year,$month];

for ($j = 1; $j <= $d; $j++) {
    $newDate = $yr . "-" . $mnth . "-" . $j;
    $status = attStatus($con, $newDate, $yr, $fetch->loc_id, $fetch->loc_type, $fetch->mstr_emp_id);
    
    $day_st = $status == "P" ? "one" : ($status == "A" ? "two" : ($status == "s" ? "three" : ($status == "H" ? "four" : ($status == "AHD" ? "four" : ($status == "OD" ? "four" : ($status == "ON OD" ? "four" : ($status == "OFF OD" ? "four" : ($status == "FL" ? "four" : ($status == "HL" ? "four" : ($status == "H" ? "four" : ($status == "HD" ? "four" : ($status == "FHD" ? "four" : ($status == "SHD" ? "four" : "false")))))))))))));
    
    if ($status['status'][0] != 'S') {
        $day_st = isset($status['status'][1]) && $status['status'][1] != '' ? $status['status'][1] : $status['status'][0];
    } else {
        $day_st = isset($status['status'][1]) && $status['status'][1] != '' ? $status['status'][1] : $status['status'][0];
    }
    
    $monthdays_data[] = $day_st;          
}

                    $present = [];
                    $present = attendanceComponents($con, $msdt, $mldt, $fetch->mstr_emp_id, $yr);

                    $ttlpresent = $present[0];
                    $ttlabsent = $present[1];
                    $offday = $present[2];
                    $od = $present[3];

                        if ($offday > 0 && ($ttlpresent > 0 || $present[4] == $od || ($present[4] != $od && $od > 2))){
                            //---------Here we calculate total in report phase by adding total present,total absent and total off days.
                          $totalrpt = $ttlpresent + $ttlabsent + $offday + $od;
                        }else{
                          $totalrpt = 0;
                        }


                        $ftchflrw = TotalFullLeave($con, $fetch->mstr_emp_id, $msdt, $mldt);
                        if ($ftchflrw > 0){
                          $fl = $ftchflrw * 1;
                        }else{
                          $fl = 0;
                        } 


                        $ftchhlrw = TotalHalfLeave($con, $fetch->mstr_emp_id, $msdt, $mldt);
                        if ($ftchhlrw > 0){
                          $hl = $ftchhlrw * 0.5;
                        }else{
                          $hl = 0;
                        }

                    $ap = $ttlpresent + $offday + $od - $hl;
                    $ab = $totalrpt - $ap;

                              $latecome = Totallatecome($con, $fetch->loc_id, $fetch->mstr_emp_id, $msdt, $mldt, $yr);
                              $earlygo = Totalearlygo($con, $fetch->loc_id, $fetch->mstr_emp_id, $msdt, $mldt, $yr);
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
                              $unique_id = $fetch->loc_id . "-" . $fetch->loc_type . "-" . $yr . "-" . $mnth;
                              $ftchdrftao = mysqli_query($con, "SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$fetch->mstr_emp_id'");
                              $ftchdrftaorw = mysqli_num_rows($ftchdrftao);
                              $ftchdrftaors = mysqli_fetch_object($ftchdrftao);
                              if ($ftchdrftaorw > 0){
                                $ao = $ftchdrftaors->ao;
                              }else{
                                $ao = 0;
                              } //Fetching ao if present in draft endssss.. //$srvc_reg = $ftchloc_tprs->srvc_reg_id;
                              //Fetch joining date...
                              $ftchjoindt = mysqli_query($con, "SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id`='$fetch->srvc_reg_id'");
                              $doj = mysqli_fetch_object($ftchjoindt);
                              $a = date("Y-m-d", strtotime($doj->date_of_joining . "+90 days")); //echo '<td class="ladjustmentc'.$sl.'">'.$srvc_reg.'-'.$mstr_id.'-'.$msdt.'-'.$mldt.'-'.$a.'</td>';
                              $lvbldata = lvdetails($con, $fetch->srvc_reg_id, $fetch->mstr_emp_id, $msdt, $mldt, $a, $fl, $hl);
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

                          $lvb_d=$lvbldata[0];
                          $lvcb = $lb - $lvadjust;

                              if($pdmns < 0){
                                  $pd = $ap + $lvadjust + $pdmns;
                                }
                                else
                                {
                                  $pd = $ap + $lvadjust;
                                }

                   $attdtls_data =[$ttlpresent,$ttlabsent,$offday,$od ,$totalrpt,$fl,$hl,$ap,$ab,$lvb_d,$lvadjust,$ao,$ld,$lvcb,$pd];

                   $lineData = array_merge($basicdtls_data,$monthdays_data,$attdtls_data);
                  fputcsv($file,$lineData);
                   $basicdtls_data = [];
                   $monthdays_data = [];
                   $attdtls_data = [];
           } 
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>