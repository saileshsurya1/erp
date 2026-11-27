<?php 
//require_once('../auth.php');
require_once('../config.php');
require_once ('../new_header.php');


$apprv_dt      = date('Y-m-d');
$apprvr_id     = $_SESSION['ERP_SESS_ID'];


// query for od approval
if(isset($_GET['aid'])) {
    $aid           = $_GET['aid'];
    $last_id_qry   = mysqli_query($con,"SELECT od_req_no FROM `hr_outstation_duty` where od_status ='Approved' order by `od_req_no` DESC limit 1;");
    $count         = mysqli_num_rows($last_id_qry);
    if($count >= 1) {
        $get_last_id = mysqli_fetch_object($last_id_qry);
        $req_auto_id = $get_last_id->od_req_no+1;
    } else {
        $req_auto_id = 1;
    }
    $sql_update    = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Approved',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id',od_req_no ='$req_auto_id' WHERE id='$aid'");
   
    if($sql_update) {
        $msg = '1';
        echo '<script>window.location.href = "mngoutstation.php?msg1='.$msg.'";</script>'; 
    }
}
   
//for OUTOD approval/rejection..start
if(isset($_GET['outaid'])){  // query for od approval
    $outaid           = $_GET['outaid'];
    $sql_outupdate1   = mysqli_query($con,"UPDATE hr_outstation_duty SET outtime_status ='Approved',outod_apprv_dt='$apprv_dt',outod_apprv_by='$apprvr_id' WHERE id='$outaid'");
    if($sql_outupdate1) {
        $msg = '8';
        echo '<script>window.location.href = "mngoutstation.php?msg8='.$msg.'";</script>';   
    }
}

//for OUTOD approval/rejectio  
if(isset($_GET['outrid'])){
   $outrid           = $_GET['outrid'];
   $sql_outupdate2   = mysqli_query($con, "UPDATE hr_outstation_duty SET outtime_status = 'Rejected',outod_apprv_dt='$apprv_dt',outod_apprv_by='$apprvr_id' WHERE id = '$outrid'");
   if($sql_outupdate2) {
      $msg = '9';
      echo '<script>window.location.href = "mngoutstation.php?msg8='.$msg.'";</script>'; 
   }
}

// Update query for od reject
if(isset($_GET['rid'])) {
   $rid           = $_GET['rid'];
   $sql_update1   = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Rejected',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id' WHERE id='$rid'");
   if($sql_update1) {
      $msg        = '2';
      echo '<script>window.location.href = "mngoutstation.php?msg2='.$msg.'";</script>'; 
   }
}

// Update query for reapply
if(isset($_GET['raid'])) {
   $raid          = $_GET['raid'];
   $sql_update1   = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Pending',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id' WHERE id='$raid'");
   if($sql_update1) {
        $msg          = '3';
        echo '<script>window.location.href = "mngoutstation.php?msg3='.$msg.'";</script>';   
   }
}

// CL approval by TL
if(isset($_GET['claid'])) {
   $claid      = $_GET['claid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET tl_apprv_cl ='TL Approved',is_apprv ='1',cl_tl_apprv_date='$apprv_dt', tl_apprv_person='$apprvr_id' WHERE row_id='$claid' AND is_apprv='0'");
   $msg        = '4';
   echo '<script>window.location.href = "mngoutstation.php?msg4='.$msg.'";</script>';
}
 
//CL rejection by TL
if(isset($_GET['clrid'])) {  
   $clrid      = $_GET['clrid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET tl_apprv_cl ='TL Rejected',is_apprv ='3', cl_tl_apprv_date='$apprv_dt', tl_apprv_person='$apprvr_id' WHERE row_id='$clrid' AND is_apprv='0'");
   if($sql_update){
    $msg       = '5';
    echo '<script>window.location.href = "mngoutstation.php?msg5='.$msg.'";</script>';  
   }
}
 
// CL approval by HR
if(isset($_GET['hraid'])) {   
   $hraid      = $_GET['hraid'];
   $sql_update = mysqli_query($con,"UPDATE `hr_outstation_duty_addnl_cl` SET `hr_apprv_cl` ='HR Approved',`is_apprv` ='2',`cl_hr_apprv_date`='$apprv_dt', `hr_apprv_person`='$apprvr_id' WHERE `row_id`='$hraid' AND `is_apprv`='1'");
   
   if($sql_update) {    
       //Checking Wheather OB for this id exist or not.
      $chkob        = mysqli_query($con,"SELECT `leave_date`, SUM(leave_type) AS 'leave' FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2'");
      while($chkobrs = mysqli_fetch_object($chkob)) {
         $dates[] = $chkobrs->leave_date;
         $totallv = $chkobrs->leave;  
      }
       
      $chkob1 = mysqli_query($con,"SELECT `leave_date` FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2' ORDER BY `leave_date` ASC LIMIT 1");
      while($chkobrs1 = mysqli_fetch_object($chkob1)) {
         $dates1[]    = $chkobrs1->leave_date; 
      }
      $sdate = $dates[0];

      //Getting servc id from OD table.......
      $chksrvcid     = mysqli_query($con,"SELECT `emp_srvc_reg_id`,`p_name` FROM `hr_outstation_duty` WHERE `id`='$hraid' AND `status`='1'");
      $chksrvcidrs   = mysqli_fetch_object($chksrvcid);
      $ddate         = date('Y-m-01',strtotime($sdate));//1st day of a month......
      $ldtofm        = date('Y-m-t', strtotime($sdate));
      $create_on     = date('Y-m-d');
      
      if($ldtofm < $create_on) {
         foreach($dates1 as $dt) {    
            $eachdt     = $dt;
            $stdt       = date('Y-m-01', strtotime($eachdt));
            $attMonth   = date('m', strtotime($eachdt));
            $attYear    = date('Y', strtotime($eachdt));
            $enddt      = date('Y-m-t', strtotime($eachdt));
            $enddt      = date('Y-m-d', strtotime('+1 day', strtotime($enddt)));

            $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
            $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);
                                
            $ftchcl        = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth' AND YEAR(a.`leave_date`) = '$attYear' ");
            $ftchclrs      = mysqli_fetch_object($ftchcl);

            //TOTal Leave of that month........
            $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`fullday`='fullday') AS z");
            $chk_res2t = mysqli_fetch_assoc($chk_qry2t);

            $ftch2t  = $chk_res2t['fh'];
            $ftch3t  = $chk_res2t['sh'];
            $ftch4t  = $chk_res2t['flh'];

            if(isset($ftch2t)) {
               $fthlt = $ftch2t * 0.5;
            } else {
               $fthlt = 0;
            }
            if(isset($ftch3t)) {
               $ftslt = $ftch3t * 0.5;
            } else {
               $ftslt = 0;
            }
            if(isset($ftch4t)){
               $ftfldt = $ftch4t;
            }else{
               $ftfldt = 0;
            }

            $allt    = $fthlt + $ftslt + $ftfldt;
            $ttlob   = ($ftchlvobcbrs->monthly_ob + $totallv);
            $ttlcb   = (($ftchlvobcbrs->monthly_ob + $totallv)-$allt);
   
            if($ttlcb <= 0) {
               $ttlcb = 0;
            }
                      
            $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob', `monthly_cb`='$ttlcb' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
            
               
            $ftchlvobcbnxtm   = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");
            $ftchlvobcbnxtmrs = mysqli_fetch_object($ftchlvobcbnxtm);
            $attMonth1        = date('m', strtotime($enddt));
            $attYear1         = date('Y', strtotime($enddt));
                  
            $ftchcl1          = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
            $ftchclrs1        = mysqli_fetch_object($ftchcl1);

            $a1               = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
            $res1             = mysqli_fetch_object($a1);
            $lvpm             = $res1->per_month; 
                  
            $nwob = $ttlcb + $lvpm + $ftchclrs1->odlv; 
            $updateobnm = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$nwob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");   
         }    
      } else {
         $ftchlvobcb    = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
         $ftchlvobcbrs  = mysqli_fetch_object($ftchlvobcb);

         $attMonth1     = date('m', strtotime($ddate));
         $attYear1      = date('Y', strtotime($ddate));
            
         $ftchcl1       = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
         $ftchclrs1     = mysqli_fetch_object($ftchcl1);
         $ttlob         = $ftchlvobcbrs->monthly_ob + $totallv;
      
         $updateob      = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
      }
    $msg = '6';
    echo '<script>window.location.href = "mngoutstation.php?msg6='.$msg.'";</script>';   
   }
}
 
//CL rejection by HR
if(isset($_GET['hrrid'])) {  
   $hrrid      = $_GET['hrrid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET hr_apprv_cl ='HR Rejected',is_apprv ='4', cl_hr_apprv_date='$apprv_dt', hr_apprv_person='$apprvr_id' WHERE row_id='$hrrid' AND is_apprv='1'");
   if($sql_update) {
     $msg = '7';
     echo '<script>window.location.href = "mngoutstation.php?msg7='.$msg.'";</script>';   
   }
}
?>
<script>
   $(document).ready(function() { 
     startclock ();
   })
///////////////////////////////////////
   $(function(){
      $('#attncid').click(function(){
         alert("Out Time has Already been Updated through Attendance PunchIn Time");
      })
   });
///////////////////////////////////////
   $(function(){
      $('#manualid').click(function(){
         alert("Out Time has Already been Updated Manually");
      })
   });
///////////////////////////////////////
   $(function(){
      $('#pendingid').click(function(){
         alert("Out Time is Pending for Approval");
      })
   });
///////////////////////////////////////
   $(function(){
      $('#disable').click(function(){
         alert("You haven't Your Previous OD Out Time, So You can't Apply Another OD Now!");
      })
   });
///////////////////////////////////////
   $(document).ready(function() {
      $('#all_request_table').DataTable();
      $('#my_request_table').DataTable();
      $('#pending_request_table').DataTable();
      $('#all_cl_request_table').DataTable();
      $('#my_request_cl_table').DataTable();
      $('#pending_cl_tl_request_table').DataTable();
      $('#pending_cl_hr_request_table').DataTable();
   })
/////////////// sweet alert start ////////////////////////   

   <?php if(isset($_GET['msg1'])) { ?>
     
      $(document).ready(function(){
         swal({
            title: "OD Approval!",
            text: "Approved Successfully!",
            type: "success"
            }). then(function() {
            window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
         });
      });
   <?php } ?>

////////////////////////////////////////////

   <?php if(isset($_GET['msg2'])) { ?>
      $(document).ready(function() {
         swal({
            title: "OD Rejection!",
            text: "Rejected Successfully!",
            type: "success"
            }). then(function() {
            window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
         });
      });
   <?php } ?>

/////////////////////////////////////////
   <?php if(isset($_GET['msg3'])) { ?>
      $(document).ready(function(){
         swal({
            title: "OD Reapply!",
            text: "Reapplied Successfully!",
            type: "success"
            }). then(function() {
            window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
         });
      });
   <?php } ?>

//////////////////////////////////////////
   <?php if(isset($_GET['msg4'])) { ?>
      $(document).ready(function() {
         swal({
            title: "CL Team Lead Approval!",
            text: "CL Approved Successfully!",
            type: "success"
            }). then(function() {
            window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
         });
      });
   <?php } ?>
///////////////////////////////////
   <?php if(isset($_GET['msg5'])) { ?>
      $(document).ready(function() {
         swal({
            title: "CL Team Lead Rejection!",
            text: "CL Rejected Successfully!",
            type: "success"
            }). then(function() {
            window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
         });
      });
   <?php } ?>
///////////////////////////////////
    <?php if(isset($_GET['msg6'])) { ?>
        $(document).ready(function(){
            swal({
                title: "CL Hr Approval!",
                text: "CL Approved Successfully!",
                type: "success"
                }). then(function() {
                window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
        });
    <?php } ?>
///////////////////////////////////
    <?php if(isset($_GET['msg7'])) { ?>
        $(document).ready(function(){
            swal({
                title: "CL Hr Rejection!",
                text: "CL Rejected Successfully!",
                type: "success"
                }). then(function() {
                window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
        });
    <?php } ?>
////////////// OUTOD Approval/Rejection start /////////////////////
    <?php if(isset($_GET['msg8'])) { ?>
        $(document).ready(function(){
            swal({
                title: "OD Out Time Approval!",
                text: " Out Time Approvaed Successfully!",
                type: "success"
                }). then(function() {
                window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
        });
    <?php } ?>
////////////////////////////////////////////////////
    <?php if(isset($_GET['msg9'])) { ?>
        $(document).ready(function(){
            swal({
                title: "OD Out Time Rejection!",
                text: " Out Time Rejected Successfully!",
                type: "success"
                }). then(function() {
                window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
        });
   <?php } ?>
//////////////////////////////////////
    <?php if(isset($_GET['msg10'])) { ?>
        $(document).ready(function(){
            swal({
                title: "OD Out Time Applied!",
                text: " Out Station Duty Updated Successfully!",
                type: "success"
                }). then(function() {
                window.location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
        });
   <?php } ?>
</script>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3">Manage Outstation Duty</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix">
                        <div class="panel-title pull-left">
                            <?php 
                                $ftchatdmonth   = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC");
                                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                            
                                if($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL ) {
                                    $month  = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;                    
                                    $date   = new DateTime($month);
                                    $date->modify('first day of next month');
                            
                                    $ldt    = $date->format('Y-m-d');
                                } else {
                                    $ldt = '2020-12-31';
                                }

                                $a      = $fetch1->intime;
                                //code to check attendance processing of a month.....end
                                $str    = $a; 
                                $a      = (explode(" ",$str));
                            ?>
                            <button onClick = 'javascript:location.href="outstationduty.php"' class="btn btn-success btn-xs fw-bolder">ADD OUTSTATION DUTY</button>
                        </div>
                        <div class="pull-right">
                            <ul class="nav nav-tabs">
                                <!---OD--->
                                <?php 
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","216","385","427","72");       
                                    if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) {
                                ?>
                                <li class="active"><a href="#all" data-toggle="tab"><b>All Out of Office Duty</b></a></li>
                                <?php } ?>
                                <li class="<?php echo (in_array($_SESSION['ERP_SESS_ID'], $adminID)) ? '' : 'active';?>"><a href="#my_request" data-toggle="tab"><b>My Request Out of Office Duty</b></a></li>
                                <?php
                                    $a = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
                                    $b = mysqli_fetch_object($a);
                                    $c = $b->cnt;
                                    if (isset($c) && $c != '0') {
                                ?>
                                <li>
                                    <a href="#pendings" data-toggle="tab"><b>Pendings OD&nbsp;&nbsp;( <?php echo  $c ;?> )</b></a>
                                </li>
                                <?php } ?>
                                <!---OD--->
                                <!--OD outtime approval start-->
                                <?php 
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $a1 = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending'");
                                    $b1 = mysqli_fetch_object($a1);
                                    $c1 = $b1->cnt;
                                    if (isset($c1) && $c1 != '0') {
                                ?>
                                <li> <a href="#pendingsoutod" data-toggle="tab"><b>Pendings Return Post OD&nbsp;&nbsp;( <?php echo  $c1 ;?> )</b></a> </li>
                                <?php }
                                // CL
                                if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) { ?>
                                <li> <a href="#all_cl" data-toggle="tab"><b>All CL</b></a> </li>
                                <?php } ?>
                                <li><a href="#my_request_cl" data-toggle="tab"><b>My Request CL</b></a></li>
                                <?php 
                                    $sess_id    = $_SESSION['ERP_SESS_ID'];
                                    $a          = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='$sess_id'");
                                    $a1         = mysqli_fetch_object($a);
                                    $a2         = $a1->mstr_ref_id;
                                    
                                    if($a2 == '0') {
                                        $b      = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `emp_name`='$sess_id'");   
                                        $b1     = mysqli_fetch_object($b);
                                        $b2     = $b1->hierarchy_level;
                                        $c2     = $b1->department_id;
                                    } else if($a2 != '0') {
                                        $b      = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `ref_id`='$a2'");  
                                        $b1     = mysqli_fetch_object($b);
                                        $b2     = $b1->hierarchy_level;
                                        $c2     = $b1->department_id;  
                                    }

                                    if($b2 == '1') {
                                        $sql_pending = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,hr_outstation_duty_addnl_cl h WHERE x.dept_id = '$c2' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND  x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");  
                                        $count = mysqli_num_rows($sql_pending);
                                ?>
                                <li><a href="#pendings_cl_tl" data-toggle="tab"><b>Pendings CL(RA)&nbsp;&nbsp;( <?php echo  $count ;?> )</b></a></li>
                                <?php }
                                $sql_pending1 = mysqli_query($con,"SELECT x.* FROM  hr_outstation_duty_addnl_cl y, hr_outstation_duty x WHERE y.hr_apprv_cl='Pending' AND y.is_apprv = '1' AND x.additional_cl = 'Yes' AND x.id = y.row_id group by x.id");
                                $count1 = mysqli_num_rows($sql_pending1);
                                $hradminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","215","385");
                                if (in_array($_SESSION['ERP_SESS_ID'], $hradminID)) { ?>
                                <li><a href="#pendings_cl_hr" data-toggle="tab"><b>Pendings CL(HR)&nbsp;&nbsp;( <?php echo  $count1 ;?> ) </b></a></li>
                                <?php } ?>
                                <!-- CL -->
                            </ul>
                        </div>
                    </div>
                    <div class="p-1 panel-body">
                        <div class="tab-content">                           
                            <div class="tab-pane fade in active" id="all">
                                <?php
                                if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) { ?>
                                <div class="tab-pane fade in active" id="all">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="all_request_table">
                                            <thead>
                                                <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>OD In Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $i=1;
                                                    $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, em.fullname as reportPerson
                                                                            FROM hr_outstation_duty as x 
                                                                            LEFT JOIN mstr_emp as y on x.p_name = y.id
                                                                            LEFT join hr_department as k on x.dept_id=k.id
                                                                            LEFT JOIN hr_location as l on x.location_id=l.id
                                                                            LEFT JOIN hr_employee_service_register as sr on x.p_name = sr.emp_name
                                                                            LEFT JOIN mstr_emp as em on sr.reporting_person = em.id
                                                                            WHERE x.status='1' ORDER BY x.id DESC");
                                                    while($fetch1=mysqli_fetch_object($query)){
                                                ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $fetch1->created_on;  ?></td>
                                                    <td><?php echo $fetch1->intime; ?></td>
                                                    <td><?php echo $fetch1->fullname;  ?></td>
                                                    <td><?php echo $fetch1->dept_name;  ?></td>
                                                    <td><?php echo $fetch1->lname;  ?></td>
                                                    <td><?php echo $fetch1->od_type;  ?></td>
                                                    <td><?php echo $fetch1->auth_person;  ?></td>
                                                    <td><?php echo $fetch1->od_status; ?></td>
                                                    <td><?php echo $fetch1->reportPerson; ?></td>
                                                    <td><a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    </td>
                                                </tr>
                                                <?php $i++; } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <!--------------My Request panel --start---------------------------------->
                            <div class="tab-pane fade <?php if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                {echo 'in active';} ?>" id="my_request">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="my_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>OD Out Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $session_id = $_SESSION['ERP_SESS_ID'];
                                                // echo "SELECT x.*, y.fullname, k.dept_name, l.lname, em.fullname as reportPerson
                                                //                         FROM hr_outstation_duty as x 
                                                //                         LEFT JOIN mstr_emp as y on x.p_name = y.id
                                                //                         LEFT join hr_department as k on x.dept_id=k.id
                                                //                         LEFT JOIN hr_location as l on x.location_id=l.id
                                                //                         LEFT JOIN hr_employee_service_register as sr on x.p_name = sr.emp_name
                                                //                         LEFT JOIN mstr_emp as em on sr.reporting_person = em.id
                                                //                         WHERE x.status='1' AND x.p_name='$session_id' ORDER BY x.id DESC";
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, em.fullname as reportPerson
                                                                        FROM hr_outstation_duty as x 
                                                                        LEFT JOIN mstr_emp as y on x.p_name = y.id
                                                                        LEFT join hr_department as k on x.dept_id=k.id
                                                                        LEFT JOIN hr_location as l on x.location_id=l.id
                                                                        LEFT JOIN hr_employee_service_register as sr on x.p_name = sr.emp_name
                                                                        LEFT JOIN mstr_emp as em on sr.reporting_person = em.id
                                                                        WHERE x.status='1' AND x.p_name='$session_id' ORDER BY x.id DESC");
                                                $i=1;
                                                while($fetch1=mysqli_fetch_object($query)) {
                                            
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->outtime;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->outtime_status; ?></td>
                                                <td><?php echo $fetch1->reportPerson; ?></td>
                                                <td width="15%"> <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                <?php 
                                                    //code to check attendance processing of a month.....start
                                                    $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                    $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                    $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                    if($chkattmnthrw >0) {
                                                      $ldt =  $chkattmnthrs->dater;
                                                    } else {
                                                       $ldt = '2020-12-31';
                                                    }
                                                    $a = $fetch1->intime;
                                                    $b = $fetch1->outtime;

                                                    //code to check attendance processing of a month.....end
                                                    $str        = $a; 
                                                    $a          = (explode(" ",$str));
                                                    $b          = (explode(" ",$b));
                                                    $startDate  = new DateTime($a[0]);
                                                    $endDate    = new DateTime($b[0]);
                                                    $holidays   = array();
                                          
                                                    while ($startDate <= $endDate) {
                                                        if ($startDate->format('w') == 0) {
                                                            $sundays = $startDate->format('Y-m-d');
                                                            array_push($holidays,$sundays);
                                                        }
                                                        $startDate->modify('+1 day');
                                                    }

                                                    $sid            = $_SESSION['ERP_SESS_ID']; 
                                                    $ftechempdtl    = mysqli_query($con,"SELECT x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name=y.id AND x.emp_name='$sid' UNION (SELECT a.location_id FROM hr_employee_service_register a, mstr_emp b WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND b.id='$sid' )");        
                                                    $ftechempdtlrs  = mysqli_fetch_object($ftechempdtl);
                                          
                                          
                                                    $sql_common     = mysqli_query($con,"SELECT y.dated FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$ftechempdtlrs->location_id' AND (y.`dated` BETWEEN '$a[0]' AND '$b[0]') GROUP BY dated");
                                                    
                                                    if(mysqli_num_rows($sql_common) > 0 ) {
                                                        while($fetch_common = mysqli_fetch_object($sql_common)) {
                                                            $dated = $fetch_common->dated;                    
                                                            array_push($holidays,$dated);
                                                        }
                                                    }
                                                    
                                                    if($fetch1->outtime == '0000-00-00 00:00:00' && $fetch1->od_status == 'Approved' && $a[0] > $ldt) { ?>
                                                        <a href="outstationduty.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                    <?php } else if($fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->outtime_status == 'Pending' && $a[0]>= $ldt) { ?>
                                                        <a href="#" id="pendingid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                    <?php } else if($fetch1->od_type == 'Outstation Duty' && $fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->attendance_outtime == '1' && $fetch1->outtime_status=='Approved'){ ?>
                                                        <a href="#" id="attncid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                    <?php } else if($fetch1->outtime_status=='Approved' && $fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->attendance_outtime == '0') { ?>
                                                        <a href="#" id="manualid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                    <?php }else if($a[0] < $ldt) {?>
                                                        <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                    <?php }

                                                    if(($fetch1->outtime_status == 'Approved') && ($fetch1->additional_cl == 'No' || $fetch1->additional_cl == 'Pending') && $fetch1->outtime != '0000-00-00 00:00:00' && ($fetch1->od_type == 'Offduty' && $a[0]>= $ldt) && count($holidays) > 0) { ?>
                                                        <a href="outstation_addnlcl.php?ftchid=<?php echo $fetch1->id ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CL</b></a>
                                                    <?php } else if($fetch1->additional_cl == 'Yes') { ?>
                                                    <button  class="btn btn-success btn-xs" style="font-weight: bold;">CL Applied</button>
                                                    <?php } 
                                                    if($fetch1->od_status == 'Rejected' && $a[0]>= $ldt) { ?>
                                                    <a href="mngoutstation.php?raid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Reapply?');">ReApply</button></a>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pendings">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="pending_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>OD Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $i=1;
                                                $adminID = array("1","2","8", "12","16","19","24","42","43","53","427","74","82","89","175","312","335","216","385");   
                                                $query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname, em.fullname as reportPerson FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l,`mstr_emp` em WHERE r.ref_id = m.`mstr_ref_id` AND em.id = r.reporting_person AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending' AND h.dept_id=k.id AND h.location_id=l.id");
                                                while($fetch1=mysqli_fetch_object($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->intime;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->od_status; ?></td>
                                                <td><?php echo $fetch1->reportPerson; ?></td>
                                                <td style="width:19%">
                                                    <?php 
                                                        //code to check attendance processing of a month.....start
                                                        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                        $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                        if($chkattmnthrw >0) {
                                                          $ldt =  $chkattmnthrs->dater;
                                                        } else {
                                                           $ldt = '2020-12-31';
                                                        }
                                                        $a      = $fetch1->intime;
                                                        //code to check attendance processing of a month.....end
                                                        $str    = $a; 
                                                        $a      = (explode(" ",$str));
                                                        //echo $a[0]; echo $ldt;
                                                    ?>
                                                        <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($a[0] >= $ldt) { ?>
                                                        <a href="mngoutstation.php?aid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                        <a href="mngoutstation.php?rid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                    <?php } else if($a[0] < $ldt) { ?>
                                                        <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                        <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                     
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!----------------Pending request OUTOD--start--------------------------->
                            <div class="tab-pane fade" id="pendingsoutod">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="pending_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>OD Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $i = 1;
                                                $adminID    = array("1","2","8", "12","16","19","24","42","43","53","427","74","82","89","175","312","335","216","385");
                                                $query      = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending' AND h.dept_id=k.id AND h.location_id=l.id");
                                                while($fetch1=mysqli_fetch_object($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->intime;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->od_status; ?></td>
                                                <td style="width:19%">
                                                    <?php 
                                                        //code to check attendance processing of a month.....start
                                                        $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                        $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                        $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                    
                                                        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                        $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                        if($chkattmnthrw >0) {
                                                          $ldt =  $chkattmnthrs->dater;
                                                        } else {
                                                           $ldt = '2020-12-31';
                                                        }
                                                        $a = $fetch1->intime;
                                                        //code to check attendance processing of a month.....end
                                                        $str = $a; 
                                                        $a = (explode(" ",$str));
                                                        //echo $a[0];
                                                    ?>
                                                        <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php if($a[0] >= $ldt) { ?>
                                                        <a href="mngoutstation.php?outaid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                        <a href="mngoutstation.php?outrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                    <?php } else if($a[0] < $ldt){ ?>
                                                        <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                        <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                     
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-------------All_cl tabs table---start--------------------------------->  
                            <div class="tab-pane fade" id="all_cl">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="all_cl_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $i = 1;
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_type <> 'Onduty' AND (x.additional_cl = 'Yes' OR x.additional_cl = 'No') ORDER BY y.id DESC");
                                                while($fetch1=mysqli_fetch_object($query)) {
                                    
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                    <?php
                                                    $clnuq = $fetch1->unique_id;
                                                    $clqry = mysqli_query($con, "SELECT y.is_apprv, x.additional_cl FROM `hr_outstation_duty_addnl_cl` y, `hr_outstation_duty` x where y.unique_id = $clnuq AND y.is_apprv='0' AND x.unique_id=y.unique_id");
                                                    $clfch = mysqli_fetch_object($clqry);?>
                                                <td>
                                                    <?php 
                                                        if(isset($clfch->is_apprv) !='' && $clfch->additional_cl == 'Yes'){
                                                            echo "Pending";
                                                        } else {
                                                            echo "<i style='color:red;'><b>Check View for Details</b></i>";
                                                        }
                                                    ?>
                                                </td>
                                                <td><a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View CL</b></a></td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!---------------------My Request_cl panel --start------------------------->
                            <div class="tab-pane fade" id="my_request_cl">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="my_request_cl_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>OD Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Pending With</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $i = 1;
                                                $session_id = $_SESSION['ERP_SESS_ID'];
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, em.fullname as reportPerson FROM `hr_outstation_duty` x,`mstr_emp` y,`mstr_emp` em,`hr_department` k,`hr_location` l,`hr_employee_service_register` sr WHERE x.p_name = sr.emp_name AND sr.reporting_person = em.id AND x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_type <> 'Onduty' AND x.p_name='$session_id' AND (additional_cl = 'Yes' OR additional_cl = 'No') ORDER BY y.id DESC");
                                                while($fetch1=mysqli_fetch_object($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->intime; ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;?></td>
                                                    <?php 
                                                    $clnuq = $fetch1->unique_id;
                                                    $clqry = mysqli_query($con, "SELECT y.is_apprv, x.additional_cl FROM `hr_outstation_duty_addnl_cl` y, `hr_outstation_duty` x where y.unique_id = $clnuq AND y.is_apprv='0' AND x.unique_id=y.unique_id");
                                                    $clfch = mysqli_fetch_object($clqry);
                                                    ?>
                                                <td>
                                                    <?php 
                                                        if(isset($clfch->is_apprv) !='' && $clfch->additional_cl == 'Yes'){
                                                            echo "Pending";
                                                        } else {
                                                            echo "<i style='color:red;'><b>Check View for Details</b></i>";
                                                        }
                                                    ?>
                                                </td>
                                                <td><?php echo $fetch1->reportPerson; ?></td>
                                                    <?php 
                                                    //code to check attendance processing of a month.....start
                                                        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                        $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                        if($chkattmnthrw >0) {
                                                          $ldt =  $chkattmnthrs->dater;
                                                        } else {
                                                           $ldt = '2020-12-31';
                                                        }
                                                        $a      = $fetch1->intime;
                                                        $str    = $a; 
                                                        $a      = (explode(" ",$str));
                                                    ?>
                                                <td>
                                                    <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View CL</b></a>
                                                <?php if(isset($clfch->is_apprv) && $a[0]>= $ldt) { ?>
                                                    <a href="outstation_addnlcl.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Pending CL</b></a>
                                                <?php } else if($a[0] < $ldt){?>
                                                    <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Edit Pending CL</b></a>
                                                <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!--------------Pending_cl_tl Request panel --start-------------------------->
                            <?php $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","385");?>
                            <div class="tab-pane fade" id="pendings_cl_tl">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="pending_cl_tl_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Casual Leave</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $i = 1;
                                                $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","385");
                                                $sess_id = $_SESSION['ERP_SESS_ID'];
                                                $a = mysqli_query($con,"SELECT COUNT(*) AS num FROM `hr_employee_service_register` WHERE `reporting_person`='$sess_id'");
                                                $ars = mysqli_fetch_object($a);
                                                $b2 = $ars->num;  

                                                if($b2 > 0) {
                                                    $query = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
                                                }
                                                while($fetch1=mysqli_fetch_object($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>
                                                <?php
                                                    $nuq = $fetch1->unique_id;
                                                    $qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                    $ftch = mysqli_fetch_object($qry);
                                                    echo $ftch->created_on;  
                                                    ?>
                                                </td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td>
                                                <?php 
                                                    $j      = 1;  
                                                    $nuq    = $fetch1->unique_id;
                                                    $qry    = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='0' AND y.unique_id = $nuq");
                                                    while($fch = mysqli_fetch_object($qry)) {
                                                        if($fch->leave_type == '0.5') {
                                                            $day = "Halfday";
                                                        } else if($fch->leave_type == '1') {
                                                            $day = "Fullday";
                                                        }
                                                            echo $j.") ".$day. "</br>";  
                                                        $j++;   
                                                    }
                                                ?>
                                                </td>
                                                <td>
                                                <?php
                                                    if($fetch1->is_apprv == '0'){
                                                    echo "Pending";
                                                    } else if($fetch1->is_apprv == '1'){
                                                    echo "TL Approved";
                                                    } else if($fetch1->is_apprv == '2'){
                                                    echo "HR Approved";
                                                    } else if($fetch1->is_apprv == '3'){
                                                    echo "TL Rejected";
                                                    } else if($fetch1->is_apprv == '4') {
                                                    echo "HR Rejected";
                                                    }
                                                    ?>
                                                </td>
                                                    <?php
                                                        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                        $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                        if($chkattmnthrw >0) {
                                                          $ldt =  $chkattmnthrs->dater;
                                                        } else {
                                                           $ldt = '2020-12-31';
                                                        }
                                                        $a = $fetch1->intime;
                                                        //code to check attendance processing of a month.....end
                                                        $str = $a; 
                                                        $a = (explode(" ",$str));
                                                    ?>
                                                <td style="width:19%">
                                                    <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                <?php if($a[0] >= $ldt) { ?>
                                                    <a href="mngoutstation.php?claid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                    <a href="mngoutstation.php?clrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                <?php } else if($a[0]<$ldt){?>
                                                    <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                    <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                 
                                                <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!------------Pending_cl_HR Request panel --start-------------------->
                            <?php
                                $hradminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","215","385");
                                if (in_array($_SESSION['ERP_SESS_ID'], $hradminID)) { ?>
                            <div class="tab-pane fade" id="pendings_cl_hr">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="pending_cl_hr_request_table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Casual Leave</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $i = 1;
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_type <> 'Onduty' AND x.additional_cl = 'Yes' AND h.row_id=x.id AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
                                                while($fetch1=mysqli_fetch_object($query)) {
                                    
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>
                                                <?php
                                                    $nuq = $fetch1->unique_id;
                                                    $qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                    $ftch = mysqli_fetch_object($qry);
                                                    echo $ftch->created_on;  
                                                    ?>
                                                </td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td>
                                                <?php 
                                                    $j = 1;  
                                                    $nuq = $fetch1->unique_id;
                                                    $qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='1' AND y.unique_id = $nuq");
                                                    
                                                    
                                                    while($fch = mysqli_fetch_object($qry)) {
                                                        if($fch->leave_type == '0.5') {
                                                            $day = "Halfday";
                                                        } else if($fch->leave_type == '1') {
                                                            $day = "Fullday";
                                                        }
                                                            echo $j.") ".$day. "</br>";     
                                                        $j++;
                                                    }
                                                ?>
                                                </td>
                                                <td>
                                                <?php 
                                                    if($fetch1->is_apprv == '0'){
                                                    echo "Pending";
                                                    } else if($fetch1->is_apprv == '1'){
                                                    echo "TL Approved";
                                                    } else if($fetch1->is_apprv == '2'){
                                                    echo "HR Approved";
                                                    } else if($fetch1->is_apprv == '3'){
                                                    echo "TL Rejected";
                                                    } else if($fetch1->is_apprv == '4') {
                                                    echo "HR Rejected";
                                                    }
                                                    else{
                                                    echo "";
                                                    }
                                                    ?>
                                                </td>
                                                    <?php
                                                        $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-01')) AS dater FROM `hr_attendance_monthly_details` a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.mstr_id='".$_SESSION[ERP_SESS_ID]."' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                                        $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                                        $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                                        if($chkattmnthrw >0) {
                                                          $ldt =  $chkattmnthrs->dater;
                                                        } else {
                                                           $ldt = '2020-12-31';
                                                        }
                                                        $a = $fetch1->intime;
                                                        //code to check attendance processing of a month.....end
                                                        $str = $a; 
                                                        $a = (explode(" ",$str));
                                                    ?>
                                                <td style="width:24%">
                                                    <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                <?php if($a[0] >= $ldt) { ?>
                                                    <a href="mngoutstation.php?hraid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                    <a href="mngoutstation.php?hrrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                    <a href="outstation_addnlcl.php?hrid=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit CL</b></a>
                                                <?php } else if($a[0]<$ldt){?>
                                                    <a href="#"><button class="btn btn-success btn-xs" disabled onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                    <a href="#"><button  class="btn btn-danger btn-xs" disabled onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                    <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Edit CL</b></a>                        
                                                <?php } ?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>