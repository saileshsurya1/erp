<?php 
date_default_timezone_set('Asia/Kolkata');
require_once('../auth.php');
require_once('../config.php');
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$sid = $_SESSION['ERP_SESS_ID'];
/////////// Getting location wise office Time //////////////

    $get_emp_loaction        = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='".$_SESSION['ERP_SESS_ID']."' UNION (SELECT x.id as empID, x.emp_name as name,x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id ='".$_SESSION['ERP_SESS_ID']."')");
    $res_get_emp_location    = mysqli_fetch_object($get_emp_loaction);
  
    $get_locationwise_ofcintime     = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing WHERE office = '".$res_get_emp_location->location_id."' order by id desc limit 1");
    $res_locationwise_ofcintime     = mysqli_fetch_object($get_locationwise_ofcintime);
    $res_intime                     = $res_locationwise_ofcintime->in_time;
    $res_outtime                    = $res_locationwise_ofcintime->out_time;
  
////////// Getting attendance Process Date ////////////////////    

    $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='$sid' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
    
    $chkattmnthrw = mysqli_num_rows($chkattmnth);
    $chkattmnthrs = mysqli_fetch_object($chkattmnth);
   
    if($chkattmnthrw > 0) {
      $attendance_process_date =  $chkattmnthrs->dater;
      $attendanceProcessDate = date('Y-m',strtotime($attendance_process_date));
    } else {
       echo '';
    }
   
if (isset($_POST['outduty'])) {
    $today = date('Y-m-d');
    $p_name = $_POST['p_name'];
    $location_name      = $_POST['location_name'];
    $department         = $_POST['dept_name'];
    $dept_head          = $_POST['dept_head'];
    $od_type            = $_POST['od_type'];
    $whr_to_visit       = mysqli_real_escape_string($con, $_POST['whr_to_visit']); 
    $work_detail        = mysqli_real_escape_string($con, $_POST['work_detail']);
    $instructed_by      = mysqli_real_escape_string($con, $_POST['instructed_by']);
    
    if($od_type == 'Onduty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
    } else if($od_type == 'Offduty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeoffdutyval']));
    } else if($od_type == 'Outstation Duty') {
        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
    } 
    
    $dateintime = date('Y-m-d', strtotime($intime));
   
    /////////// Getting attendance of the current date ///////////////////// 
    //echo "SELECT pdate,p_in_time,m_in_time,p_out_time,m_out_time FROM hr_attendance_mstr WHERE pdate = '$dateintime' AND mstr_emp_id = '$p_name'";
    $get_attendance = mysqli_query($con, "SELECT pdate,p_in_time,m_in_time,p_out_time,m_out_time FROM hr_attendance_mstr WHERE pdate = '$dateintime' AND mstr_emp_id = '$p_name'");
    $res_attendance = mysqli_fetch_object($get_attendance);
    //print_r($res_attendance);  
   
    if($od_type == 'Onduty') {
        $get_outtime = mysqli_query($con, "SELECT outtime,intime,estimateouttime FROM `hr_outstation_duty` WHERE p_name='$p_name' AND estimateouttime <> '0000-00-00 00:00:00' AND date(estimateouttime)>='$dateintime' AND intime<='$intime' AND od_status <> 'Rejected'");
        if(mysqli_num_rows($get_outtime) > 0) {
            while($res_outtime = mysqli_fetch_object($get_outtime)) {
                if($res_outtime ->outtime != '0000-00-00 00:00:00' && $res_outtime ->intime < $intime && $intime < $res_outtime->outtime) {
                    $msg = "you can't apply for od during outstaion";
                    $intime = '';
                } else if($res_outtime ->outtime == '0000-00-00 00:00:00' && $res_outtime ->intime < $intime && $intime < $res_outtime->estimateouttime) {
                    $msg = "you can't apply for od during outstaion";
                    $intime = '';
                }   else {
                    if(mysqli_num_rows($get_attendance) > 0){
                        $get_same_date_onduty = mysqli_query($con, "SELECT intime,outtime FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$dateintime' AND intime < '$intime' AND estimateouttime = '0000-00-00 00:00:00' AND od_status <> 'Rejected' ORDER BY intime DESC LIMIT 1");
                        if(mysqli_num_rows($get_same_date_onduty) >= 0) {
                            $res_same_date_onduty = mysqli_fetch_object($get_same_date_onduty);
                            if($res_same_date_onduty->outtime != '0000-00-00 00:00:00' && $res_same_date_onduty->intime < $intime && $intime < $res_same_date_onduty->outtime) {
                              $msg = "your time is not eligible for od ";
                                $intime = '';
                            } else {
                                $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
                               
                            }
                        } else {
                            $intime = '';
                           
                        }
                    } else {
                        $msg = "You were absent on that day.";
                        $intime = '';
                    }
                }
            }
           
        } else {
            if(mysqli_num_rows($get_attendance) > 0){
                $get_same_date_onduty = mysqli_query($con, "SELECT intime,outtime FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$dateintime' AND intime < '$intime' AND estimateouttime = '0000-00-00 00:00:00' AND od_status <> 'Rejected' ORDER BY intime DESC LIMIT 1");
                //echo "SELECT intime,outtime FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$dateintime' AND intime < '$intime' AND estimateouttime = '0000-00-00 00:00:00' AND od_status <> 'Rejected' ORDER BY intime DESC LIMIT 1";
                if(mysqli_num_rows($get_same_date_onduty) > 0) {
                   //echo 'jkkk';
                    $res_same_date_onduty = mysqli_fetch_object($get_same_date_onduty);
                    if($res_same_date_onduty->outtime != '0000-00-00 00:00:00' && ($intime > $res_same_date_onduty->intime && $intime < $res_same_date_onduty->outtime)) {
                         $msg = "your time is not eligible for od ";
                        $intime = '';
                    } else {
                        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
                        //echo 3;
                    }
                } else {
                    $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeondutyval']));
                    //echo '4';
                }
            } else {
                //echo 'lkkk';
                 echo $msg = "You were absent on that day.";
                $intime = '';
                //echo $msg;
            }
        }
        
    } elseif($od_type == 'Offduty') {
        $get_outtime = mysqli_query($con, "SELECT outtime,intime,estimateouttime FROM `hr_outstation_duty` WHERE p_name='$p_name' AND estimateouttime <> '0000-00-00 00:00:00' AND date(estimateouttime)>='$dateintime' AND intime<='$intime' AND od_status <> 'Rejected'");
        if(mysqli_num_rows($get_outtime) > 0) {
            while($res_outtime = mysqli_fetch_object($get_outtime)) {
                if($res_outtime ->outtime != '0000-00-00 00:00:00' && $res_outtime ->intime < $intime && $intime < $res_outtime->outtime) {
                    $msg = "you can't apply for od during outstation";
                    $intime = '';
                } else if($res_outtime ->outtime == '0000-00-00 00:00:00' && $res_outtime ->intime < $intime && $intime < $res_outtime->estimateouttime) {
                    $msg = "you can't apply for od duringgggggg outstation";
                    $intime = '';
                }   else {
                    $get_onduty_record = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND (date(intime) = '$dateintime') AND od_type='Offduty' AND od_status <> 'Rejected'");
                    if(mysqli_num_rows($get_onduty_record) == '0') {
                        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeoffdutyval']));
                    } else {
                        $msg = "your time is not eligible for od ";
                        $intime = '';
                    }
                }
            }
        } else {
            $get_onduty_record = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND (date(intime) = '$dateintime') AND od_type='Offduty' AND od_status <> 'Rejected'");
            if(mysqli_num_rows($get_onduty_record) == '0') {
                $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeoffdutyval']));
            } else {
                $msg = "your time is not eligible for od ";
                $intime = '';
            }
        }
    } elseif($od_type == 'Outstation Duty'){
        //echo "miki";
        $get_outtime = mysqli_query($con, "SELECT outtime,intime FROM `hr_outstation_duty` WHERE p_name='$p_name' AND estimateouttime <> '0000-00-00 00:00:00' AND date(estimateouttime)>='$dateintime' AND intime<='$intime' AND od_status <> 'Rejected'");
        $res_outtime = mysqli_fetch_object($get_outtime);
        if(mysqli_num_rows($get_outtime)) {
            if($res_outtime ->outtime == '0000-00-00 00:00:00') {
                $msg = "you can't apply for od during outstaion";
                $intime = '';
            } else {
                if($res_outtime ->outtime > $intime) {
                  $msg = "you can't apply for od during outstaion";  
                  $intime = '';
                } else {
                    if($intime > $res_outtime ->intime) {
                        $msg = "you can't apply for od during outstaion";
                    } else {
                        $get_onduty_record = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND intime = '$intime' AND od_status <> 'Rejected'");
                        if(mysqli_num_rows($get_onduty_record) == '0') {
                            $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                        } else {
                            $get_same_date_onoffduty = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$dateintime' AND od_status <> 'Rejected'");
                            while($get_same_date_onoffdutyrs = mysqli_fetch_object($get_same_date_onoffduty)) {
                                if(($get_same_date_onoffdutyrs->od_type == 'Onduty' || $get_same_date_onoffdutyrs->od_type == 'Offduty') && $get_same_date_onoffdutyrs->intime !='0000-00-00 00:00:00') {
                                    $get_last_outtime = mysqli_query($con, "SELECT intime,outtime FROM hr_outstation_duty WHERE p_name = '$p_name' AND intime > '$intime'");
                                    $res_last_outtime = mysqli_fetch_object($get_last_outtime);
                                    if($res_last_outtime->outtime != '0000-00-00 00:00:00') {
                                        if($res_last_outtime->outtime < $intime) {
                                            $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                                        } else {
                                            $msg = "you can't";
                                            $intime = '';
                                        }
                                    } else {
                                        if($res_last_outtime->intime < $intime) {
                                            $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                                        } else {
                                            $msg = "you can't";
                                            $intime = '';
                                        }
                                    }
                                } else {
                                    $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                                }
                            }
                        }
                    }
                }
            }
        } else {
                $get_same_date_onoffduty = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$dateintime' AND od_status <> 'Rejected'");
                while($get_same_date_onoffdutyrs = mysqli_fetch_object($get_same_date_onoffduty)) {
                    if(($get_same_date_onoffdutyrs->od_type = 'Onduty' || $get_same_date_onoffdutyrs->od_type = 'Offduty') && $get_same_date_onoffdutyrs->intime !='0000-00-00 00:00:00') {
                        $get_last_outtime = mysqli_query($con, "SELECT intime,outtime FROM hr_outstation_duty WHERE p_name = '$p_name' AND intime > '$intime' AND od_status <> 'Rejected'");
                        $res_last_outtime = mysqli_fetch_object($get_last_outtime);
                        if($res_last_outtime->outtime != '0000-00-00 00:00:00') {
                            if($res_last_outtime->outtime < $intime) {
                                $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                            } else {
                                $msg = "you can't";
                                $intime = '';
                            }
                        } else {
                            if($res_last_outtime->intime < $intime) {
                                $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                            } else {
                                $msg = "you can't";
                                $intime = '';
                            }
                        }
                    } else {
                        $intime = date("Y-m-d H:i:s", strtotime($_POST['intimeosval']));
                    }
                }
            }
    }
  
  //estimated out time..........
    if($_POST['estout'] != '') {
        $estout     = date("Y-m-d H:i:s", strtotime($_POST['estout']));
        $estdate    = date('Y-m-d', strtotime($estout));
        $esttime    = date('H:i:s', strtotime($estout));
        $get_est_out = mysqli_query($con, "SELECT intime as minintime FROM hr_outstation_duty WHERE p_name = '$p_name' AND intime > '$intime' AND od_status <> 'Rejected' ORDER BY intime ASC LIMIT 1");
        $res_est_out = mysqli_fetch_object($get_est_out);
        if(mysqli_num_rows($get_est_out) > 0 ) {
            if($estout < $res_est_out->minintime) {
                $get_intime_attend = mysqli_query($con, "SELECT p_in_time,m_in_time FROM hr_attendance_mstr WHERE mstr_emp_id  = '$p_name' AND pdate = '$estdate'");
                $res_intime_attend = mysqli_fetch_object($get_intime_attend);
                $get_intime_onoffduty = mysqli_query($con, "SELECT * FROM hr_outstation_duty WHERE p_name = '$p_name' AND date(intime) = '$estdate' AND (od_type='Onduty' OR od_type='Offduty') AND od_status <> 'Rejected'");
                
                
                if(mysqli_num_rows($get_intime_attend) > 0 && ($res_intime_attend->p_in_time != '00:00:00' || $res_intime_attend->m_in_time != '00:00:00')) {
                    echo $res_intime_attend->p_in_time;
                    if($esttime >= $res_intime_attend->p_in_time || $esttime >= $res_intime_attend->m_in_time) {
                        $msg = "you can't";
                        $estout = '';
                        echo '1';
                    } else {
                        $estout     = date("Y-m-d H:i:s", strtotime($_POST['estout']));
                        echo '2';
                    }
                } else {
                    $estout     = date("Y-m-d H:i:s", strtotime($_POST['estout'])); 
                     echo '3';
                } 
            } else {
                echo $msg = "you can't apply";  
                $estout = '';
                 echo '4';
            }
        } else {
           $estout     = date("Y-m-d H:i:s", strtotime($_POST['estout'])); 
            echo '5';
        }
    } else {
        $estout = '0000-00-00 00:00:00';
        
    }   
   
    //get month and year of in time...
     $intime;
     $getmonthyr = date("Y-m", strtotime($intime));
     $appliedDate = date('Y-m', strtotime(date($getmonthyr)));
    
    $time = date("H:i:s", strtotime($intime));
    $ofctime = date('H:i:s',strtotime($res_intime));
    
    if($res_get_emp_location->location_id == 0 || $res_get_emp_location->location_id == "") {
        $ofcIntime = '';
    } else {
        $ofcIntime = ($time > $ofctime) ? "After" : "Before"; 
    }

   
    $ofc_outtime        = '0';
    if($od_type == 'Outstation Duty') {
        $date1      = new DateTime($estout);
        $date2      = new DateTime($intime);
        $diff       = $date2->diff($date1);
        $days       = $diff->format("%ddays");
        
        $hours      = $diff->format("%hhrs");
        $minutes    = $diff->format("%imin");
        $duration   = $days.' '.$hours.' '. $minutes;
    } else {
        $duration           = '0';
    }
    
    $authority_to_meet  = mysqli_real_escape_string($con, $_POST['auth_person']);
    $addnl_cl           = 'Pending';
    $od_status          = 'Pending';
    $od_apprv_date      = '0000-00-00 00:00:00';
    $created_on         = date('Y-m-d H:i:s');
    $unique_id          = date("Ymdhis");
    $emp_srvc_reg_id    = $_POST['empsrvc_reg_id'];
    if($estout < $created_on){
        $outtime = $estout;
    }else{  $outtime = '0000-00-00 00:00:00'; }
    //Checking wheather od already applied or not........
   // echo $intime;
    if($intime != '') {
       //echo $attendanceProcessDate;
       //echo $appliedDate;
        if ($attendanceProcessDate < $appliedDate ) {
             $query = mysqli_query($con, "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,od_req_no,outtime_status,od_apprv_by,outod_apprv_dt,outod_apprv_by,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofcIntime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','0','0','0','0000-00-00 00:00:00','0','0','$estout')");
            //echo "INSERT INTO hr_outstation_duty(unique_id,emp_srvc_reg_id,p_name,location_id,dept_id,dept_head_id,od_type,whr_to_visit,work_detail,instructed_by,intime,ofc_intime,outtime,ofc_outtime,duration,auth_person,additional_cl,created_on,od_status,status,od_apprv_date,od_req_no,outtime_status,od_apprv_by,outod_apprv_dt,outod_apprv_by,attendance_outtime,estimateouttime) VALUES('$unique_id','$emp_srvc_reg_id','$p_name','$location_name','$department','$dept_head','$od_type','$whr_to_visit','$work_detail','$instructed_by','$intime','$ofcIntime','$outtime','$ofc_outtime','$duration','$authority_to_meet','$addnl_cl','$created_on','$od_status','1','$od_apprv_date','0','0','0','0000-00-00 00:00:00','0','0','$estout')";
            //exit;
            if($query) {
                 "<script>window.location.href = 'mngoutstation.php';</script>";
            } else {
                $msg = 'Something went wrong';
            }
        } else {
            $msg = 'Your date is not eligible for OD';
        }
    } else {
        $msg = 'Your date is not eligible for OD';
    }
}


/////////////////////////////////////////////////////////////////

if(isset($_GET['id'])) {
    $id         = $_GET['id'];
    $fetchquery = mysqli_query($con, "SELECT x.*,y.fullname, l.lname, d.dept_name FROM `hr_outstation_duty` x, `mstr_emp` y, `hr_location` l, `hr_department` d Where x.`p_name`=y.`id` AND x.`location_id`=l.`id` AND x.`dept_id`= d.`id` AND x.`id`='$id'");
    $result     = mysqli_fetch_object($fetchquery);
    $indatetime = $result->intime;
    $indate     = date('Y-m-d', strtotime($indatetime));
    $intime     = date('Y-m-d', strtotime($indatetime));

    if($result) {
        $dept_hd_id         = $result->dept_head_id;
        $fetch_sub_query    = mysqli_query($con, "SELECT z.fullname FROM mstr_emp z WHERE z.id='$dept_hd_id'");
        $fetch_sub_query_res = mysqli_fetch_object($fetch_sub_query);
        $dept_hd_name       = $fetch_sub_query_res->fullname;
    }
}
?>


