<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php');
     require_once('attendance_function.php');

/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_raise_attendance.php
            # About Page: This page is used to fetch employee attendance details for AJAX link .
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-01-31 

            # Modification By: 2022-09-30,2022-11-22
            # Modification Date: Sradha Suman Behera

            # Linked Page(s): hr_employe_attreport_view.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty,hr_attendance_draftsave
*/
?>

<?php
$mstr_id = 89;
$msdt = '2023-10-01';
$mldt = '2023-10-10';
$year = '2023';
$l_id = '1';
                        
                        $msdt = '2023-10-01';
                        $mldt = '2023-10-10';
                        $startDate = strtotime($msdt);
                        $endDate = strtotime($mldt);
                        
                        
                        
                         $sundaysc = array();
                        
                        while($startDate <= $endDate){
                              $dayOfWeek = date('w', $startDate);
                                if ($dayOfWeek == 0) {
                                  $sundaysc[] = date('Y-m-d',$startDate);
                                 
                               }
                          
                          $startDate = strtotime('+1 day', $startDate);
                        }
                        echo"<pre>";print_r($sundaysc);
                       
                        
                        
                                        /*$msdt = '2023-10-01';
                                        $mldt = '2023-10-10';
                                        
                                        $startDate = strtotime($msdt);
                                        $endDate = strtotime($mldt);
                                        
                                        $sundaysc = array();
                                        
                                        while ($startDate <= $endDate) {
                                        if (date('w', $startDate) == 0) { // 0 corresponds to Sunday
                                        $sundaysc[] = date('Y-m-d', $startDate);
                                        }
                                        
                                        $startDate = strtotime('+1 day', $startDate);
                                        }
                                        
                                        print_r($sundaysc);*/
               
               
                  //Checking wheather the array is empty or not...
                if (empty($sundaysc)) {
                    $sundays=0;
                }
                else{
                //$xy='2023-04-01';
                $date1 = date('Y-m-d', strtotime($msdt.'+5 days'));
                // move the internal pointer to the end of the array
                $keys = array_keys($sundaysc);
                 $last = end($keys);
               
                $sundays=0;
              
                 for($x=0;$x<=$last;$x++)
                   {     
                       //echo $sundaysc[$x];
                     if($sundaysc[$x] == $msdt)
                       {
                           
                         $qry = mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL 1 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL 5 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT a.`pdate` FROM `hr_attendance_mstr` a, `hr_outstation_duty` b WHERE b.`p_name`=a.`mstr_emp_id` AND a.`pdate`=`hr_attendance_mstr`.`pdate` AND a.`mstr_emp_id`=`hr_attendance_mstr`.`mstr_emp_id` AND a.`pdate` BETWEEN date(b.`intime`) AND date(b.`outtime`) AND b.`od_status`='Approved')");
                         $qryrs = mysqli_fetch_object($qry);
                         if($qryrs->num != '5')
                          { $sundays=$sundays+1; }
                       }
                     else if($msdt < $sundaysc[$x] && $sundaysc[$x] < $date1)
                       {
                          $qry =  mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) AND `in_app_status` IN ('1','3') 
                         UNION (SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         UNION (SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`mstr_emp_id`='$mstr_id' AND x.`pdate` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) 
                             AND EXISTS(SELECT x.`pdate` FROM `hr_outstation_duty` y WHERE y.`p_name`='$mstr_id' AND x.`pdate` BETWEEN date(y.`intime`) AND date(y.`outtime`) AND y.`od_status`='Approved'))");
                        $qrytrw = mysqli_num_rows($qry);
                         
                         
                         if($qrytrw > '0')
                         { $sundays=$sundays+1; }
                        // echo "SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN '$xy' AND '$sundays[$x]' AND `in_app_status` IN ('1','3') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )";
                      }
                    else{
                         $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL -5 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT a.`pdate` FROM `hr_attendance_mstr` a, `hr_outstation_duty` b WHERE b.`p_name`=a.`mstr_emp_id` AND a.`pdate`=`hr_attendance_mstr`.`pdate` AND a.`mstr_emp_id`=`hr_attendance_mstr`.`mstr_emp_id` AND a.`pdate` BETWEEN date(b.`intime`) AND date(b.`outtime`) AND b.`od_status`='Approved')");
                        $qryrs = mysqli_fetch_object($qry);
                       if($qryrs->num != '5')
                         { $sundays=$sundays+1; }
                        }
                      }
                echo $sundays;
    
                }
    
    $ttlhldy = mysqli_query($con, "SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
    $ttlhldyrs = mysqli_fetch_array($ttlhldy);
    $ttlholidy = $ttlhldyrs['holidays'];
    $ttladhldy = mysqli_query($con, "SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
    //echo "SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'";
    $ttladhldyrs = mysqli_fetch_array($ttladhldy);
     $ttladholidy = $ttladhldyrs['addholiday'];
    
    if ($ttlholidy) {
        $ttlholidy = $ttlholidy;
    } else {
        $ttlholidy = 0;
    }
    if ($ttladholidy) {
        $ttladholidy = $ttladholidy;
    } else {
        $ttladholidy = 0;
    }
    // Off days=total holidays+total_additional_holidays_sundays
    $offdays = $ttlholidy + $ttladholidy + $sundays;
    if ($l_type == 'office') {
        if ($offdays > 0 && ($ttlpresent > 0 || $tabsent == $od || ($tabsent != $od && $od > 2))) {
            $offday = $offdays;
        } else {
            $offday = 0;
        }
    } else {
        if ($offdays > 0 && ($ttlpresent > 0 || $tabsent == $od || ($tabsent != $od && $od > 2))) {
            $offday = $offdays;
        } else {
            $offday = 0;
        }
    }
  
              
?>