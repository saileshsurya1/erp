<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
$session_id = $_SESSION['ERP_SESS_ID'];
$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
      
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$session_id'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,y.hierarchy_level,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                                                                  
                               $depts = $afmstrdata->department_id;
                               $h_levels = $afmstrdata->hierarchy_level;
$sesid = array("1","42","12");

if(isset($_POST['message']) && isset($_POST['approve_id'])){
    //echo "hi";
	$approv_id = $_POST['approve_id'];
	//echo $reject_id;
	$message  = $_POST['message'];
    date_default_timezone_set('Asia/Kolkata');
    $cdate = date('Y-m-d h:i:s');
    
if($depts == '11' && $h_levels == '1'){
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET hr_actn ='1', hr_msg='$message', hrmsg_by='$_SESSION[ERP_SESS_ID]', hrmsg_on='$cdate' WHERE hamd_req_id='$approv_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
}
else if($depts == '2' && $h_levels == '1'){
    
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET f_actn ='1', f_msg='$message', fmsg_by='$_SESSION[ERP_SESS_ID]', fmsg_on='$cdate' WHERE hamd_req_id='$approv_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
    
}
else if(in_array($_SESSION['ERP_SESS_ID'], $sesid)){
    
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET m_actn ='1', m_msg='$message', mmsg_by='$_SESSION[ERP_SESS_ID]', mmsg_on='$cdate' WHERE hamd_req_id='$approv_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
     //Delete draft for the month....
    $deletdraft = mysqli_query($con,"DELETE FROM 'hr_attendance_draftsave' WHERE `unique_id`='$approv_id'");
    
    if($sql_update && $deletdraft){
        mysqli_commit($con);
         //Added by Umesh majhi
    include('ado_update.php');
        //AO addition to leave balance
    /////////
       }
    else{
        mysqli_rollback($con);
       }
    
}
}
if(isset($_POST['message']) && isset($_POST['recheck_id'])){
    //echo "hi";
	$recheck_id = $_POST['recheck_id'];
	//echo $reject_id;
	$message  = $_POST['message'];
    date_default_timezone_set('Asia/Kolkata');
    $cdate = date('Y-m-d h:i:s');
    
    
    //--------------------------------------------------------------------------------------------------------
    $selectdtls = mysqli_query($con,"SELECT * FROM hr_attendance_appr_details WHERE hamd_req_id='$recheck_id' ORDER BY id DESC LIMIT 1");
    $selectdtlsrs = mysqli_fetch_object($selectdtls);
    $lid = $selectdtlsrs->l_id;
    $l_type = $selectdtlsrs->l_type;
    $year = $selectdtlsrs->fyear;
    $month = $selectdtlsrs->fmonth;
    $hamd_req_id = $selectdtlsrs->hamd_req_id;
     $created_on = date('Y-m-d H:i:s');
    
   
    
    
if($depts == '11' && $h_levels == '1'){
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET hr_actn ='2', hr_msg='$message', hrmsg_by='$_SESSION[ERP_SESS_ID]', hrmsg_on='$cdate' WHERE hamd_req_id='$recheck_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
    if($sql_update)
    {
     /* $query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `status`) VALUES ('$l_id','$l_type','$year','$month','$hamd_req_id ',1,'0','0','0','','','','','','','','','','$created_on',1)";
         
         $insqry2= mysqli_query($con, $query2);
         //echo mysqli_error($con);*/
         
    }
}
else if($depts == '2' && $h_levels == '1'){
    
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET f_actn ='2', f_msg='$message', fmsg_by='$_SESSION[ERP_SESS_ID]', fmsg_on='$cdate' WHERE hamd_req_id='$recheck_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
    if($sql_update)
    {
     /* $query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `status`) VALUES ('$l_id','$l_type','$year','$month','$hamd_req_id ',1,'0','0','0','','','','','','','','','','$created_on',1)";
         
         $insqry2= mysqli_query($con, $query2);
         //echo mysqli_error($con);
         */
    }
    
}
else if(in_array($_SESSION['ERP_SESS_ID'], $sesid)){
    
    $sql_update = mysqli_query($con,"UPDATE hr_attendance_appr_details SET m_actn ='2', m_msg='$message', mmsg_by='$_SESSION[ERP_SESS_ID]', mmsg_on='$cdate' WHERE hamd_req_id='$recheck_id' ORDER BY id DESC LIMIT 1");
    //echo "UPDATE hr_leave_app SET first_approve_status ='2',reject_msg='$message',reject_msg_by='$_SESSION[ERP_SESS_ID]' WHERE id='$reject_id'";
    if($sql_update)
    {
      /*$query2 = "INSERT INTO `hr_attendance_appr_details`(`l_id`, `l_type`, `fyear`, `fmonth`, `hamd_req_id`, `round_no`, `hr_actn`, `f_actn`, `m_actn`, `hr_msg`, `hrmsg_by`, `hrmsg_on`, `f_msg`, `fmsg_by`, `fmsg_on`, `m_msg`, `mmsg_by`, `mmsg_on`, `created_on`, `status`) VALUES ('$l_id','$l_type','$year','$month','$hamd_req_id ',1,'0','0','0','','','','','','','','','','$created_on',1)";
         
         $insqry2= mysqli_query($con, $query2);
         //echo mysqli_error($con);
         */
    }
    
}
}

?>
