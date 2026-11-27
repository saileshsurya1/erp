
<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php/*
if (isset($_POST['raisededuc'])) {//------check the function.
    if(!empty($_POST['update'])){
    //Deduction Detail Entry
    $unique_id = $_POST['deduction_type'].'-'.$_POST['my_details'].'-'.$_POST['org_id'].'-'.$_POST['loc_id'];
    $created_on = date('Y-m-d H:i:s');
    $raise_prsn = $_SESSION['ERP_SESS_ID'];
    $raise_msg = mysqli_real_escape_string($con,$_POST['message']);
    $loc_id = $_POST['loc_id'];
     //echo $loc_id;
    //$loc_type = $_POST['loc_type'];
       // echo $loc_type;
        $org_id = $_POST['org_id'];
        $ddct_id = $_POST['deduction_type'];
        $my_details = $_POST['my_details'];
    $ddctndtlentry = mysqli_query($con,"INSERT INTO `hr_monthly_deduction` (`uniqueid`, `loc_id`, `org_id`, `deduction_id`, `month`, `created_on`, `raise_prsn`,`approval_status`,`status`) VALUES('$unique_id','$loc_id','$org_id','$ddct_id','$my_details','$created_on','$raise_prsn','0','1')");
    
    echo mysqli_error($con);
    
    
//--------Loop Starts here.
	
 foreach($_REQUEST["update"] as $updatekey=>$value){//------loop for checked data
  
     $row_id = $_REQUEST['update'][$updatekey];
     $dept_id = $_REQUEST['dept_id'][$updatekey];
    
     
     
     
     $my_details = mysqli_real_escape_string($con, $_POST['my_details']);
     $amount = $_REQUEST['raisea'][$updatekey];
     $created_on = date('Y-m-d H:i:s');
      $rchk_amount = '';
     $raise_prsn = $_SESSION['ERP_SESS_ID'];
     
     $raise_msg = mysqli_real_escape_string($con, $_POST['message']);
     $update_on = '';
     $update_prsn = '';
      $rchk_prsn = '';
     $rchk_req_time = '';
     $rchk_msg = '';
      $appr_time = '';
     $appr_prsn = '';
     $appr_msg = '';
     $rchked_prsn = '';
     $rchked_time = '';
     $appr_amount = '';
     
    
   
   //----------------------------------------Insert monthly deduction.
       $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`status`) VALUES('$unique_id','$row_id','$dept_id','$amount', '0', '0','$created_on', '1')");
		         echo mysqli_error($con);
	 
     //header("Location:mng_deduction_statement.php");
    
 }
        //Deduction Approval Detail Entry
        
        $ddctnapvdtl = mysqli_query($con,"INSERT INTO `hr_monthly_deduction_apvl` (`uniqueid`, `raise_prsn`, `raise_msg`, `raise_time`, `fst_stg_status`, `scnd_stg_status`, `trd_stg_status`, `scnd_req_prsn`,`scnd_req_msg`,`scnd_req_time`,`trd_req_prsn`, `trd_req_msg`, `trd_req_time`, `created_on`, `status`) VALUES('$unique_id','$raise_prsn','$raise_msg','$created_on','0','0','0','','','','','','','$created_on','1')");
        echo mysqli_error($con);
        
        
         //echo "<script>window.location.href='mng_deduction_statement.php';</script>";

 //------------------------------------------Loop Ends Here
        //header("Location:mng_deduction_statement.php");
        
        if($_GET['flw_id'] == 'papp')
    { //echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
        }
    else{
    //echo "<script>window.location.href='mng_deduction_statement.php';</script>";
}
	
        
    }//------------------------------------------2ND if clause Ends Here
else{
	$echomsg='Please select atleast one row.';
}

  
    
    
    
}
*/
?>

<?php 
   $msdt = '2023-06-01';
   $mldt = '2023-06-26';
   $mstr_id = '98';
   $year = '2023';
   $l_id = '9';
   $startDate = new DateTime($msdt);
                $endDate = new DateTime($mldt);
                $sundaysc = array();

                while ($startDate <= $endDate) {
                if ($startDate->format('w') == 0) {
                     $sundaysc[] = $startDate->format('Y-m-d');
                     }
                  $startDate->modify('+1 day');
                }
                //Checking wheather the array is empty or not...
                if (empty($sundaysc)) {
                    $sundays=0;
                }else{
                //$xy='2023-04-01';
                $date1 = date('Y-m-d', strtotime($msdt.'+5 days'));
                end($sundaysc);         // move the internal pointer to the end of the array
                $lkey = key($sundaysc);
                $sundays=0;
              
                 for($x=0;$x<=$lkey;$x++)
                   {     
                     if($sundaysc[0] == $startDate)
                       {
                           echo 'hi';
                         $qry = mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL 1 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL 5 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') 
                         AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT x.`pdate` FROM `hr_attendance_mstr` x, `hr_outstation_duty` y WHERE x.`mstr_emp_id`=y.`p_name` AND x.`pdate` BETWEEN date(`intime`) AND date(`outtime`) AND `od_status`='Approved')");
                         $qryrs = mysqli_fetch_object($qry);
                         if($qryrs->num != '5')
                          { $sundays=$sundays+1; }
                       }
                     else if($msdt < $sundaysc[$x] && $sundaysc[$x] < $date1)
                       {
                          
                         $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN '$msdt' AND DATE_ADD('$msdt', INTERVAL 5 DAY) AND `in_app_status` IN ('1','3') 
                         AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )
                         AND `pdate` NOT IN(SELECT x.`pdate` FROM `hr_attendance_mstr` x, `hr_oustation_duty` y WHERE x.`mstr_emp_id`=y.`p_name` AND x.`pdate` BETWEEN date(`intime`) AND date(`outtime`) AND `od_status`='Approved')");
                         
                         if($qryrs->num > '0')
                         { $sundays=$sundays+1; }
                        // echo "SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN '$xy' AND '$sundays[$x]' AND `in_app_status` IN ('1','3') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )";
                      }
                    else{
                        echo 'xyz';
                         $qry =  mysqli_query($con,"SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` BETWEEN DATE_ADD('$sundaysc[$x]', INTERVAL -5 DAY) AND DATE_ADD('$sundaysc[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') 
                         AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT x.`pdate` FROM `hr_attendance_mstr` x, `hr_outstation_duty` y WHERE x.`mstr_emp_id`=y.`p_name` AND x.`pdate` BETWEEN date(`intime`) AND date(`outtime`) AND `od_status`='Approved')");
                        
                        $qryrs = mysqli_fetch_object($qry);
                       if($qryrs->num != '5')
                         { $sundays=$sundays+1; }
                        }
                      }
                 //echo $sundays;
    
                }
    
    $ttlhldy = mysqli_query($con, "SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
    $ttlhldyrs = mysqli_fetch_array($ttlhldy);
    $ttlholidy = $ttlhldyrs['holidays'];
    $ttladhldy = mysqli_query($con, "SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated BETWEEN '$msdt' AND '$mldt'");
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
echo $offday;

?>