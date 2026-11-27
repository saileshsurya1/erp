<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../approvalmatrixfunction.php');
 include_once('../workflownotif.php');  ?>
 
<?php require_once '../new_header.php' ?>
<title>View Details: Suryam Group</title>
<?php
if(isset($_POST['rmv'])) // Delete query
{
$uid = $_POST['unqId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s');  
 $ipaddress = $_SERVER['REMOTE_ADDR']; 

$del = "UPDATE `hr_mnuf_attendance_processing` SET `status` = '0' WHERE `unique_id`=".$uid;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `hr_emp_attendance_approval_msg`(`dtls_msg`, `prsn_id`,  `unique_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$uid', '$created_on','6', '1','','$ipaddress')");

if($delsql) { $delmsg="Record Deleted Successfully."; 

if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{

         echo '<script type="text/javascript">location.href="mng_emp_attendance.php?rmvmsg=1"</script>';
      }

 }
}
if(isset($_POST['rck'])) // Delete query
{
$uid = $_POST['unqId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s'); 
 $ipaddress = $_SERVER['REMOTE_ADDR'];  

$del = "UPDATE `hr_mnuf_attendance_processing` SET `status_action` = '3', `apprval_flag` = '0' WHERE `unique_id`=".$uid;
$delsql = mysqli_query($con , $del);

$insqry1 = mysqli_query($con, "UPDATE `hr_emp_attendance_approval_msg` SET `act_status` = '11'  WHERE `unique_id`='$uid' AND `act_status` IN ('2','99')");

$ins_up_qry = mysqli_query($con, "INSERT INTO `hr_emp_attendance_approval_msg`(`dtls_msg`, `prsn_id`,  `unique_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$uid', '$created_on','3', '1','','$ipaddress')");

if($delsql) { $delmsg="Factory Attendance is Rechecked Successfully."; 

 if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="mng_emp_attendance.php?rckmsg=1"</script>';
   }

 }
}
?>

<?php

//FOR PARALLEL APPROVAL 

if(isset($_POST['attndsbmt'])) {  
  
  $msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
  $apprdate = date('Y-m-d');
  $uid = $_POST['unqId'];
  
  $url = 'hr/mng_emp_attendance.php';
  $menuid = getMenuById($con, $url);
  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $ipaddress = $_SERVER['REMOTE_ADDR'];

  $table = "hr_emp_attendance_approval_msg";//details table name
  $refidcol = "unique_id";// parent id coulmn name in approval details table
  $approvercol ="prsn_id";// approved by column name in approval details table
  $statuscol = "act_status";//status column name in approval details table 

  
  $newpp = mysqli_query($con, "SELECT * FROM `hr_mnuf_attendance_processing` WHERE `unique_id`=" . $uid);
  $fets = mysqli_fetch_object($newpp); 
  
  $status = $fets->status_action;
  $creator = $fets->created_by;
  $stage_no = $fets->apprval_flag;
  $request_amount = '';

  // $custage = ($_REQUEST['custage'])+ 1 ;
  // $apstatus = 1;

  $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$uid,$status,$table,$refidcol,$approvercol,$statuscol);
  // print_r($resultdatas);
  $nstatus = $resultdatas[0];//status  for main table 
  $custage = $resultdatas[1];// stage no for main table 
  $apstatus = $resultdatas[2];//status for history table
  $remark = $resultdatas[3];//remark for history table
  $apprvstageno = $resultdatas[4];//stage no for history table

  
  $insqry = mysqli_query($con, "UPDATE `hr_mnuf_attendance_processing` SET `apprval_flag` = '$custage',`status_action`='$nstatus', `remark` = '$remark' WHERE `unique_id`='$uid' ");

 
    $result = mysqli_query($con,"SELECT x.*  FROM  `hr_mnuf_attendance_report` x, `hr_mnuf_attendance_processing` z WHERE x.`unique_id` = z.`unique_id` AND z.`unique_id` = '$uid'  AND z.`status_action` = '1'");
     while($rs = mysqli_fetch_object($result)){
     
    $updqry = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `duty_no` = '$rs->duty_no',`over_time`='$rs->over_time', `ttl_time` = '$rs->total_time', `shift` = '$rs->shift' WHERE `mstr_emp_id`='$rs->mstr_id' AND `pdate` = '$rs->pdate' ");
}
  

   
 

 $msg_ins = mysqli_query($con, "INSERT INTO `hr_emp_attendance_approval_msg`( `unique_id`, `dtls_msg`, `prsn_id`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$uid','$msg','$sessionid','$created_on','1','$apstatus','$remark','$ipaddress')");

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  $deptid = getdeptid($con, $sessionid);
  $employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');


 $notificationmsg1 = "Factory Employee Attendance is approved by  :  " . $creatornm . " and pending for next stage approval."; //notification msg
    //sendWfnotification($con, $notificationmsg1, $uid, "HR", '', '',  $employeeid, "emp_attendance_view.php?unique_id=" . $uid . "&menuid=" . $menuid . "", $sessionid);
 
 if($delsql) { $apvmsg="Factory Attendance Approved Successfully.";
    if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{

         echo '<script type="text/javascript">location.href="mng_emp_attendance.php?apvmsg=1"</script>';
      }
  }
  
  
  
  
}
?>

<?php
if (isset($_POST['fhold'])) {

   $uid = $_POST['unqId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s'); 
 $ipaddress = $_SERVER['REMOTE_ADDR'];  

   
   $del = "UPDATE `hr_mnuf_attendance_processing` SET `status_action` = '4' WHERE `unique_id`=".$uid;
$delsql = mysqli_query($con , $del);
   
$ins_up_qry = mysqli_query($con, "INSERT INTO `hr_emp_attendance_approval_msg`(`dtls_msg`, `prsn_id`,  `unique_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$uid', '$created_on','4', '1','','$ipaddress')");

if($delsql) { $delmsg="Factory Employee Attendance is Hold Successfully."; 

  if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="mng_emp_attendance.php?hldmsg=1"</script>';
   }

 }
}

?>

<div id="page-wrapper">
   <section class="top-sec">
         <div class="row">
           
           <div class="panel-heading clearfix  mt-3 p-0 alert-success">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                              
                             </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Factory Attendance Details</h5>

                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                              
                                 
                             
                                <div class="list_icon text-right mr-1">
                                   <button type="submit" title="Download Excel" class="alert-success border-0 btn btn-social-icon"
                                       data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                          class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                          <a class="border-0 btn btn-social-icon" href="#" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                          </div>                                    
                                </div>
                                
                             </div>
                          <div class="panel-body">
          
               
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead>
                           <tr class="bg-dark">
                              <th>#</th>
                              <th>Employee Name</th>
                              <th>Date</th>                              
                              <th>Location</th>
                              <th>In Time</th>
                           <th>Out Time</th>
                           <th>Bio Timing</th>
                              <th>Duty No.</th>
                              <th>Over Time</th>
                              <th>Total Time</th>
                              <th>Shift</th>
                              
                           </tr>
                        </thead>
                        <tbody>
                           <?php 
                              $viewid = $_GET['unique_id'];                      
                              $dataquery = mysqli_query($con , "SELECT y.*, a.`fullname`, d.`lname`  FROM `hr_location` d, `mstr_emp` a, `hr_mnuf_attendance_report` y WHERE y.`mstr_id` = a.`id` AND y.`l_id` = d.`id` AND y.`unique_id` = '$viewid'");                        
                              
                              
                              $i=1;
                              while($nrow = mysqli_fetch_object($dataquery))
                              {
                                 $first_date = $nrow->pdate;
                                 $emp_id = $nrow->mstr_id;
                                 $loc1 = $nrow->l_id;
                                 $year = date('Y', strtotime($nrow->pdate));
                                 $ftch = mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate` = '$first_date' AND `status`='1' ORDER BY `id` ASC"); ?>                  
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td>
                                 <?php
                                    
                                    echo $nrow->fullname;  
                                    ?>
                              </td>
                              <td><?php echo date('d/m/Y', strtotime($nrow->pdate));?></td>
                              
                              <td><?php echo $nrow->lname;  ?></td>
                              <td><?php
                              $ftchtm = mysqli_query($con,"SELECT `in_time` FROM `hr_timing` WHERE `office`='$loc1' AND dated < '$first_date' ORDER BY `dated` DESC LIMIT 1");
                              $ftchtmrs = mysqli_fetch_object($ftchtm);
                              $mstrin = $ftchtmrs->in_time;
                              $mstrin2 = date("H:i:s", strtotime($mstrin));
                              $row = mysqli_fetch_array($ftch);
                              if ($row["f_in_time"] !="0000-00-00 00:00:00") {
                                  $fptm = $row["f_in_time"];
                                  $oin = date("H:i:s", strtotime($fptm));
                                  echo $oin;
                              } elseif ($row["p_in_time"] != "00:00:00" &&$row["p_in_time"] == $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  echo $oin;
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] > $mstrin2) {

                                  $chkod = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE `p_name` = '$emp_id' AND `od_status`='Approved' AND ((`od_type`='Onduty' AND date(`intime`)='$first_date' AND `ofc_intime`='Before') OR (`od_type`='Outstation Duty' AND date(`outtime`)='$first_date' AND `ofc_outtime`='Before'))");
                                  $chkodrw = mysqli_num_rows($chkod);
                                  if ($chkodrw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $ptm = $row["p_in_time"];
                                      $oin = date("H:i:s",strtotime($ptm));
                                      echo $oin;
                                  }
                              } elseif ($row["p_in_time"] != "00:00:00" && $row["p_in_time"] < $mstrin2) {
                                  $ptm = $row["p_in_time"];
                                  $oin = date("H:i:s", strtotime($ptm));
                                  echo $oin;
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] == $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  echo $oin;
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] > $mstrin2) {
                                  $chkodmin = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_intime`='Before' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                  $chkodminrw = mysqli_num_rows($chkodmin);
                                  if ($chkodminrw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $mtm = $row["m_in_time"];
                                      $oin = date("H:i:s",strtotime($mtm));
                                      echo $oin;
                                  }
                              } elseif ($row["m_in_time"] != "00:00:00" && $row["m_in_time"] < $mstrin2) {
                                  $mtm = $row["m_in_time"];
                                  $oin = date("H:i:s", strtotime($mtm));
                                  echo $oin;
                              } elseif ($row["f_in_time"] =="0000-00-00 00:00:00" && $row["p_in_time"] == "00:00:00" && $row["m_in_time"] == "00:00:00") {
                                  $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                  $onodexist2 = mysqli_query($con,"SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)='$first_date' AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND TIME(p.`outtime`)>(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND TIME(p.`outtime`)<(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc1' AND dated < date(p.`intime`) ORDER BY `dated` DESC LIMIT 1 ) AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");                              
                                  $onodexistrw = mysqli_num_rows($onodexist);
                                  $onodexist2rw = mysqli_num_rows($onodexist2);
                                  if ($onodexistrw > 0 || $onodexist2rw > 0) {
                                      $oin = $mstrin2;
                                      echo $oin;
                                  } else {
                                      $oin = "00:00:00";
                                      echo $oin;
                                  }
                              } else {
                                  $oin = "00:00:00";
                                  echo $oin;
                              }
                              ?>
                           </td>                        
                            <td><?php
                                  $ftchotm = mysqli_query($con,"SELECT `out_time` FROM `hr_timing` WHERE `office`='$loc1' ORDER BY `id` DESC LIMIT 1");
                                  $ftchotmrs = mysqli_fetch_object($ftchotm);
                                  $mstrout = $ftchotmrs->out_time;
                                  $mstrout2 = date("H:i:s", strtotime($mstrout));
                                  if ($row["in_app_status"] == "1" || $row["in_app_status"] == "3") {
                                      if ($row["f_out_time"] != "0000-00-00 00:00:00") {
                                          $fotm = $row["f_out_time"];
                                          $oout = date("H:i:s", strtotime($fotm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] < $mstrout2) {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`outtime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                              echo $oout;
                                          }
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] == $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] != "00:00:00" && $row["p_out_time"] > $mstrout2) {
                                          $potm = $row["p_out_time"];
                                          $oout = date("H:i:s", strtotime($potm));
                                          echo $oout;
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] == $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          echo $oout;
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] < $mstrout2 && $row["out_app_status"] == "3") {
                                          $chkodmout = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date' BETWEEN `intime` AND `outtime` AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodmoutrw = mysqli_num_rows($chkodmout);
                                          if ($chkodmoutrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $motm = $row["m_out_time"];
                                              $oout = date("H:i:s", strtotime($motm));
                                              echo $oout;
                                          }
                                          
                                      } elseif ($row["m_out_time"] != "0000-00-00 00:00:00" && $row["m_out_time"] > $mstrout2 && $row["out_app_status"] == "3") {
                                          $motm = $row["m_out_time"];
                                          $oout = date("H:i:s", strtotime($motm));
                                          echo $oout;
                                      } elseif ($row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $chkodotm = mysqli_query($con,"SELECT `id` FROM `hr_outstation_duty` WHERE '$first_date'=DATE(`intime`) AND `ofc_outtime`='After' AND `od_status`='Approved' AND `p_name` = '$emp_id'");
                                          $chkodotmrw = mysqli_num_rows($chkodotm);
                                          if ($chkodotmrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $potm = $row["p_out_time"];
                                              $oout = date("H:i:s", strtotime($potm));
                                              echo $oout;
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          echo $oout;
                                      }
                                  } else {
                                      if ($row["f_out_time"] == "0000-00-00 00:00:00" && $row["p_out_time"] == "00:00:00" && $row["m_out_time"] == "0000-00-00 00:00:00") {
                                          $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$first_date' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' AND DAYNAME(`intime`) NOT IN ('Sunday') AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc1' AND y.`year`='$year') AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc1' AND k.`year`='$year')");
                                          $onodexistrw = mysqli_num_rows($onodexist);
                                          if ($onodexistrw > 0) {
                                              $oout = $mstrout2;
                                              echo $oout;
                                          } else {
                                              $oout = "00:00:00";
                                              echo $oout;
                                          }
                                      } else {
                                          $oout = "00:00:00";
                                          echo $oout;
                                      }
                                  }?>

                            </td>
                            <td><?php if($row['duration'] == '')
                                                    {
                                                      echo '0Hrs 0Min';
                                                    }else{
                                                      echo $row['duration'];
                                                    }?>
                            </td>
                              <td> <?php echo $nrow->duty_no;  ?></td>
                              <td><?php echo $nrow->over_time;?></td>
                              <td><?php echo $nrow->total_time; ?></td>
                              <td><?php echo $nrow->shift; ?></td>
                              
                              
                           </tr>
                           <?php 
                              $i++;
                              } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            
               
               
               <?php 
                  $url = "hr/mng_emp_attendance.php";
                   $menuid = getMenuById($con, $url);
                    
                   $sessionid = $_SESSION['ERP_SESS_ID'];
                   $newpp = mysqli_query($con, "SELECT * FROM `hr_mnuf_attendance_processing` WHERE `unique_id`='" . $viewid ."'");
                   $fetch = mysqli_fetch_object($newpp);
                   $maintable = "hr_emp_attendance_approval_msg";
                  
                   $stage_no = $fetch->apprval_flag;
                  
                   $status = $fetch->status_action;

                   $request_amount = '';

                   $dept_id=getdeptid($con,$fetch->created_by);
                  
                   $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', $dept_id, $request_amount, $maintable,'unique_id', $viewid, 'prsn_id','act_status', $fetch->created_by);
                  
                   $approvers_array = explode(",", $approver);
                  
                   
                  ?> 
               <div class="panel panel-default" style="clear:both;">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <span id="vw1"><?php if (in_array($sessionid, $approvers_array)) {
                                                if ($status != '3') { ?>
                                       <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                                       <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                       <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                       <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                 <?php }
                                             } ?> </span>
                           </div>
                        </div>
                     </div>
         <div class="panel-body p-1">
            <div class="tab-content p-0">
              <?php  if (in_array($sessionid, $approvers_array)){
               if ($status != '3') {?>
               <div class="tab-pane fade active in" id="approvel-pills">
                  <div class="row">
                     <form method="post">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Approver Reason</h5>
                           </label>
                           <textarea class="form-control" name="dtls_msg" id="dtls_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="unqId" value="<?php echo $viewid; ?>" />
                        <input name="attndsbmt" id="attndsbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4"  />
                     </div>
                     </form>
                  </div>
               </div>
               
               <div class="tab-pane fade" id="recheck-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Recheck Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                           <input type="hidden" name="unqId" value="<?php echo $viewid; ?>" />
                           <input type="submit" name="rck" id="rck" onClick="return confirm('Are You Sure To Recheck?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <div class="tab-pane fade" id="reject-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Reject Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                           <input type="hidden" name="unqId" value="<?php echo $viewid; ?>" />
                           <input type="submit" name="rmv" id="rmv" onClick="return confirm('Are You Sure To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <div class="tab-pane fade" id="hold-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Hold Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <input type="hidden" name="unqId" value="<?php echo $viewid; ?>" />
                           <input type="submit" name="fhold" id="fhold" onClick="return confirm('Are You Sure To Hold?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <?php
                  }
                 
                  } ?>
            </div>
            
             
            
         </div>
         <!-- /.panel-body -->
   </div>
               <?php 
               
                  $custmrhistry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `hr_emp_attendance_approval_msg` x, `mstr_emp` y  WHERE x.`prsn_id`=y.`id` AND `unique_id` = '$viewid'  ORDER BY `id` DESC");
                  
                  if (mysqli_num_rows($custmrhistry) > 0) {
                  
                  ?>
               <div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <div class="panel panel-default">
   <div class="panel-heading bg-dark">
   <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
   <div class="table-responsive">
   <table class="table table-striped table-bordered table-hover">
   <thead>
   <tr class="bg-success">
      <th style="width: 73px;">Sl.NO</th>
      <th>Status</th>
      <th>By</th>
      <th>Date & Time</th>
      <th>Message</th>
      
      <th>IP Address</th>                                       
   </tr>
   </thead>
   <tbody>
   
   <?php
      
      $j = 1;
      while ($emp_ft = mysqli_fetch_object($custmrhistry)) {

         
           ?>
   <tr>
   <td><?php echo $j; ?></td>
   <?php
                                      if ($emp_ft->act_status == '3') {

                                       echo '<td class="fw-bolder text-secondary">RECHECKED</td>';
                                    } else if ($emp_ft->act_status == '6') {

                                       echo '<td class="fw-bolder text-danger">CANCELED</td>';
                                    }else if ($emp_ft->act_status == '4') {

                                       echo '<td class="fw-bolder text-default">HOLD</td>';
                                    } else if ($emp_ft->act_status == '1') {

                                       echo '<td class="fw-bolder text-success">APPROVED</td>';
                                    } else if ($emp_ft->act_status == '10') {

                                       echo '<td class="fw-bolder text-primary">RAISED</td>';
                                    }else{
                                            echo '<td class="fw-bolder text-success">' . $emp_ft->remark . '</td>';
                                      
                                    } ?>
   
   <td><?php echo $emp_ft->fullname; ?></td>
   <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->created_on)); ?></td>
   <td><?php echo $emp_ft->dtls_msg; ?></td> 
   
   <td><?php echo $emp_ft->ip_address; ?></td>                                      
   </tr>
   <?php $j++;
      } ?>
   </tbody>                            
   </table>
   </div>
   </div>
   </div>
   </div>
   
   
</div>
               <?php }?> 
            
      </div>
   </section>
</div>
<!-- /# page wrapper -->
<?php require_once('../new_footer.php'); ?>
<script>
  
      $('[data-toggle="tooltip"]').tooltip();
  </script>