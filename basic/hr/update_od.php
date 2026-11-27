<?php 
require_once('../auth.php');
require_once('../config.php');
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

date_default_timezone_set('Asia/Kolkata');

if (isset($_POST['upoutduty'])) {
    $id     = $_POST['od_id'];
    $otype  = $_POST['od_type'];
    
    if($otype == 'Outstation Duty') {
        $outtimee = date("Y-m-d H:i:s", strtotime($_POST['outtimeos']));
        $odate      = date("Y-m-d", strtotime($_POST['outtimeos']));
    } else {
        $odate      = $_POST['outdate'];
        $odtime     = date('H:i:s',strtotime($_POST['outtime']));
        $outtimee    = $odate.' '.$odtime; 
    }
    $outtime = date("Y-m-d H:i:s", strtotime($outtimee));
    //Getting applied OD's details....
    $get_applied_user = mysqli_query($con, "SELECT p_name,intime,estimateouttime FROM hr_outstation_duty WHERE id='$id'");
    $res_applied_user = mysqli_fetch_object($get_applied_user);
    $indate     = date('Y-m-d', strtotime($res_applied_user->intime));
    
    //// Getting maximum attedance time of that day ////////////////
    $get_attendance = mysqli_query($con, "SELECT pdate,p_in_time,m_in_time,p_out_time,m_out_time,GREATEST(TIME(p_in_time),TIME(m_in_time),TIME(p_out_time),TIME(m_out_time),TIME(od_out_time),TIME(od_in_time)) AS maxtime , loc_id FROM hr_attendance_mstr WHERE pdate = '$odate' AND mstr_emp_id = '".$res_applied_user->p_name."' ORDER BY pdate ASC LIMIT 1");
    $res_attendance = mysqli_fetch_object($get_attendance);
    $res_attendancerw = mysqli_num_rows($get_attendance);
    if($res_attendancerw){
    $date = $res_attendance->maxtime; 
    $time = date('H:i:s', strtotime($date));
    }else{
        $date = ''; 
        $time = '';
    }
    function validateDate($date, $format = 'Y-m-d') {
        $dateTime = DateTime::createFromFormat($format, $date);
        return $dateTime && $dateTime->format($format) === $date;
    }
    // Now you can use validateDate function
    if (validateDate($date, 'Y-m-d H:i:s')) {
        $greatest_attendance_time = $time;
    }else{
        $greatest_attendance_time = $date;
    }      
    
    $get_outtime_date = mysqli_query($con, "SELECT intime as xy FROM hr_outstation_duty WHERE p_name='".$res_applied_user->p_name."' AND date(intime)='$indate' AND intime > '".$res_applied_user->intime."' AND od_status <> 'Rejected' ORDER BY intime ASC LIMIT 1");
           $res_outtime_date = mysqli_fetch_object($get_outtime_date);
           $res_outtime_daterw = mysqli_num_rows($get_outtime_date);
           
           
    if($otype == 'Onduty' || $otype == 'Offduty') {
       
      if($res_outtime_date && isset($res_outtime_date->xy)) {
          $lstintime = date("Y-m-d H:i:s", strtotime($res_outtime_date->xy));
          if ($outtime < $lstintime) { $outtime = $odate.' '.$odtime;
            }
           else{  $outtime = ''; }
      }else{  $outtime = $outtime; }
       
    } else if($otype == 'Outstation Duty') {
        if(mysqli_num_rows($get_attendance)) {
            if($outtime <= $res_applied_user->intime && $outtime >= $greatest_attendance_time) {
                $outtime = '';
            } else {
                $outtime = date("Y-m-d H:i:s", strtotime($_POST['outtimeos']));
            }
        }
        else if($outtime <= $res_applied_user->intime)
        { $outtime = ''; }
        else if($outtime > $res_applied_user->estimateouttime)
        { $outtime = ''; }
        else{
            $outtime = '';
        }
    }
   
    $outime = date("H:i:s", strtotime($outtime));
    //$time = date('H:i:s',strtotime($lstintime));
    if($res_attendancerw > 0){
    if($res_attendance->loc_id == 0 || $res_attendance->loc_id == "" || $res_attendancerw <= 0) {
        $ofc_outtime = '';
    } else {
        $get_locationwise_ofcintime     = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing WHERE office = '".$res_attendance->loc_id."' order by id desc limit 1");
        $res_locationwise_ofcintime     = mysqli_fetch_object($get_locationwise_ofcintime);
        $res_intime                     = $res_locationwise_ofcintime->in_time;
        $res_outtimee                   = $res_locationwise_ofcintime->out_time;
        $res_outtime = date('H:i:s',strtotime($res_outtimee));
        $ofc_outtime = ($outime >= $res_outtime) ? "After" : "Before";   
    }
    }else {
        $ofc_outtime = '';  
    }
    
    $duration       = $_POST['duration'];
   
    if($outtime != '') {
        $updateod = mysqli_query($con, "UPDATE `hr_outstation_duty` SET `outtime`='$outtime',`ofc_outtime`='$ofc_outtime',`duration`='$duration',`outtime_status`='Pending' WHERE `id`='$id'");
        //echo "UPDATE `hr_outstation_duty` SET `outtime`='$outtime',`ofc_outtime`='$ofc_outtime',`duration`='$duration',`outtime_status`='Pending' WHERE `id`='$id'";
  
       if($updateod) {
            $msg="Out Station Duty Updated Successfully."; 
             echo "<script>window.location.href = 'mngoutstation.php';</script>";
        }
    } else {

       $msg = "Kindly Give Out Time Properly.";
       echo '<script>window.location.href = "outstationduty.php?id='.$id.'&msg='.$msg.'";</script>';
    }
}


?>