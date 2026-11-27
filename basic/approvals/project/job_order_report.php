<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
require_once('../../project/panel/function.php');
include_once('../../workflownotif.php'); 
?>


<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: vw_bms.php <self page name>
# About Page: This page is used for view of BMS details and assign SUB BMS.
        
# Creation By: Jyotirani panda 
# Creation Date: 2022-09-30

# Linked Page(s): 
# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr,prj_sub_bms

-->
<?php 
function empname($con,$emp_id){
   
       $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
              $fthe = mysqli_fetch_object($empname);
              return $fthe->fullname;
   }
   error_reporting(0);
   
    $firstapprove = array("18");
        $secapprove = array("1");

         $id = $_GET['id'];
  $getraise  =mysqli_query($con,"SLECT raise_reqsby  from prj_joborder_req where `jon` = '$id'");
  $rowraise = mysqli_fetch_object($getraise);
   $raise_reqsby = $rowraise->$raise_reqsby;
   
   $history = -1;
   $id = $_GET['id'];
   $prsnid = $_SESSION['ERP_SESS_ID'];
   
   if(isset($_POST['approve'])){
   
       $getid = $_GET['id'];
   
        $approve_date = date('Y-m-d H:i:s');
   
        $appstatus = mysqli_query($con,"UPDATE  prj_joborder_req SET  jon_cancel_first_stage='1' WHERE jon='$id'");
   
        $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
   
      $squeryl = mysqli_query($con,"INSERT INTO `jon_cancel_aprrove`(`jon_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$id','$dtls_msg','$prsnid','$approve_date','1')");

       $status_type = "Approved for cancel";

        $notmsg = "Joborder no. ". $id . " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$id,"Joborder Cancel",$id,"","1","approvals/pendingapprovals.php",$prsnid);
   
   echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  
   }
   
   if(isset($_POST['sec_approve'])){
   
       $getid = $_GET['id'];
   
       $approve_date = date('Y-m-d H:i:s');
   
        $appstatus = mysqli_query($con,"UPDATE  prj_joborder_req SET  jon_cancel_sec_stage='1' WHERE jon='$id'");
   
        $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
   
      $squeryl = mysqli_query($con,"INSERT INTO `jon_cancel_aprrove`(`jon_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$id','$dtls_msg','$prsnid','$approve_date','2')");

       $status_type = "Approved for cancel";

        $notmsg = "Joborder no. ". $id . " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$id,"Joborder Cancel",$id,"","$raise_reqsby","project/panel/detail_list_of_jo.php", $prsnid);

   
   echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  
       
     }
   
   if(isset($_POST['reject'])){
   
       $getid = $_GET['id'];
   
        $approve_date = date('Y-m-d H:i:s');
   
       
   
      if(in_array($prsnid, $firstapprove)){  
   
     $appstatus = mysqli_query($con,"UPDATE  prj_joborder_req SET  jon_cancel_first_stage='2' WHERE jon='$id'");
       }
     if(in_array($prsnid, $secapprove)) {
   
    $appstatus = mysqli_query($con,"UPDATE  prj_joborder_req SET    jon_cancel_sec_stage='2' WHERE jon='$id'");
     mysqli_query($con,"UPDATE  prj_joborder_req SET  raise_reqs='0' WHERE jon='$id'");
    $status_type = "Reject for cancel";

        $notmsg = "Joborder no. ". $id . " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$id,"Joborder Cancel",$id,"","$raise_reqsby","project/panel/detail_list_of_jo.php", $prsnid);
        
      }
   
    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
   
      $squeryl = mysqli_query($con,"INSERT INTO `jon_cancel_aprrove`(`jon_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$id','$dtls_msg','$prsnid','$approve_date','3')");
       mysqli_query($con,"UPDATE  prj_joborder_req SET  raise_reqs='0' WHERE jon='$id'");

        $status_type = "Reject for cancel";

        $notmsg = "Joborder no. ". $id . " ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notmsg,$id,"Joborder Cancel",$id,"","$raise_reqsby","project/panel/detail_list_of_jo.php", $prsnid);
   
  echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
   
      
   }
   
   
   // To check any work update in dpr or not
   
   $get_result = mysqli_query($con,"SELECT `work_value`  FROM `prj_dpr_subwork` WHERE  jo_no ='$id'");
    $get_data = mysqli_num_rows($get_result); 
   if($get_data>0){
   
   if(isset($_POST['submit'])){
   $cancel_by = $_SESSION['ERP_SESS_ID'];
    $jo_cancel_reason  = mysqli_real_escape_string($con,$_POST['cancel_msg']);
   
   $query = mysqli_query($con,"UPDATE prj_joborder_req  SET jo_cancel_reason='$jo_cancel_reason',jo_status='2',jo_cancelby ='$cancel_by' where jon='$id'");
   $upd_vend = mysqli_query($con,"UPDATE prj_vendor_assign SET status='2' where  vendor_jo='$id'"); 
   
   $fechtqry = mysqli_query($con,"SELECT x.*,z.* FROM `prj_joborder_req` x,`prj_joborder_req_dtls` z WHERE x.`jon` = '$id' AND  x.`uniqval`=z.`uniqcode`");
      while ($fechtobj= mysqli_fetch_object($fechtqry)) {
   
             $bms = $fechtobj->bm; 
             $unid = $fechtobj->uniqval;
   
           $get_workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fechtobj->proj_id' AND sub_prj_id = '$fechtobj->sub_proj_id' AND vendor_name = '$fechtobj->vendor' AND sub_work = '$fechtobj->bm' AND jo_no='$id'");
   
                   
          $get_workqrys = mysqli_fetch_object($get_workqry);
            if(isset($get_workqrys->work)){
                            $workvalue = $get_workqrys->work;
                          }else{
                            $workvalue = '0';
                          }
                   $workvalue.'</br>';
        if($workvalue>0){       
   
            $ftqrys = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE x.`vendor_jo`='$id' AND x.`unique_id`=y.`unique_id` AND Z.bms='$bms' AND Z.habitat=Y.habitat AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` GROUP BY y.`habitat`");
   
   
           while ($fetch= mysqli_fetch_object($ftqrys)) {
   
             $get_unique = $fetch->unique_id;
   
             $work_data = mysqli_query($con, "SELECT SUM(`work_value`) as work_value  FROM `prj_dpr_subwork` WHERE project_name = '$fechtobj->proj_id' AND sub_prj_id = '$fechtobj->sub_proj_id' AND sub_work = '$bms' AND vendor_name = '$fechtobj->vendor' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and jo_no='$fetch->vendor_jo'");
   
              $work_val = mysqli_fetch_object($work_data);
   
   
             if(isset($work_val->work_value)){
                $work_value = $work_val->work_value;
               }else{
               $work_value = '0';
                 }         
   
                 if($work_value>0){
   
   
                    $bmsqty = mysqli_query($con,"SELECT qty FROM prj_joborder_req_dtls WHERE uniqcode = '$unid' AND  bm = '$bms' ");
   
                    $ftbmqty = mysqli_fetch_object($bmsqty);
   
                     $qty_bms= $ftbmqty->qty;
   
                   $bmq = mysqli_query($con,"SELECT SUM(qty) as smqt FROM prj_vndr_bms_assign WHERE unique_id = '$fetch->unique_id' AND habitat = '$fetch->habitat' AND bms = '$bms' ");
                    $ftbmq = mysqli_fetch_object($bmq);
   
                    $qty= $ftbmq->smqt;
   
                    $available_qty =  $qty_bms-$qty;
             
   
                    $get_updets = mysqli_query($con,"UPDATE prj_joborder_req_dtls  SET  jo_qty='$available_qty' where  uniqcode='$unid' AND bm='$bms'");
                    
                          }
   
                else{
   
                  $get_updet_quty = mysqli_query($con,"UPDATE prj_vndr_bms_assign  SET  status='1' where  unique_id='$get_unique' AND habitat='$fetch->habitat'  AND bms='$bms' ");  
                 
                 // echo "UPDATE prj_vndr_bms_assign  SET  status='1' where  unique_id='$get_unique' AND habitat='$fetch->habitat'.<br>";
   
                   }
   
            }
   
          
         }else{
   
         $get_updets = mysqli_query($con,"UPDATE prj_joborder_req_dtls  SET  status='0' where  uniqcode='$unid' AND bm='$bms'");
   
         $get_bms = mysqli_query($con,"UPDATE prj_vndr_bms_assign  SET  status='1' where  unique_id='$get_unique'  AND bms='$bms'");
   
   
           }
   
       }
   
   }
   
   
   
   } else{   
   
   if(isset($_POST['submit'])){
   
   $cancel_by = $_SESSION['ERP_SESS_ID'];
    $jo_cancel_reason  = mysqli_real_escape_string($con,$_POST['cancel_msg']);
   
   $query = mysqli_query($con,"UPDATE prj_joborder_req  SET jo_cancel_reason='$jo_cancel_reason',jo_status='1',jo_cancelby ='$cancel_by' where jon='$id'");
   
   $uniqueid = mysqli_query($con,"SELECT uniqval FROM prj_joborder_req where jon='$id'");
   
   $get_uniqueid = mysqli_fetch_object($uniqueid);
   
   $uniqueid= $get_uniqueid->uniqval;
   $get_updet = mysqli_query($con,"UPDATE prj_joborder_req_dtls  SET  status='0' where  uniqcode='$uniqueid'"); 
   
   $upd_vend = mysqli_query($con,"UPDATE prj_vendor_assign  SET  status='0' where  vendor_jo='$id'"); 
   
   }
   
   } 
                 
   ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Billing Milestone: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
             <?php require_once('../../header.php'); // include Header Portion ?>
                   
             <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

    <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <div class="col-lg-6">
                     <h4 class="page-header">Job Order Report</h4>
                  </div>
                  <div class="col-lg-6">
                     <!-- Doubt -->
                     <form method="post" class="form-inline" action="vndr_stck_ftch.php" style="margin-top: 40px;float: right;">
                     </form>
                  </div>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <?php 
               ?>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->
               <span style="float:right;">
               <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
               </span>
               <?php 
                  $sqlqry = mysqli_query($con,"SELECT z.*, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total` FROM `prj_vendor` b, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`jon` = '$id' AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC");
                  
                  // echo "SELECT z.*, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total` FROM `prj_vendor` b, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`jon` = '1' AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC";
                  $ftobj = mysqli_fetch_object($sqlqry);
                  
                  ?>     
               <fieldset>
                  <div style="text-align: center;">
                     <div class="col-lg-12">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="jon">JOB Order No.: </label>
                              <?php if(isset($ftobj->jon)){ echo $ftobj->jon;} ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="dte">Date: </label>
                              <?php if(isset($ftobj->jondt)){ echo $ftobj->jondt; } ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="valu">Value: </label>
                              <?php
                                 $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$ftobj->uniqval' ");
                                 // echo "SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$ftobj->uniqval'";exit;
                                 $sumfth = mysqli_fetch_object($sumqry);
                                 if(isset($sumfth->total)){
                                     $sum = $sumfth->total;
                                 }else{
                                     $sum = '0';
                                 }
                                     echo $sum;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <?php
                                 $jo_status = mysqli_query($con,"SELECT  jo_status,jon_cancel_first_stage,jon_cancel_sec_stage FROM prj_joborder_req where jon='$id'");
                                 $get_status = mysqli_fetch_object($jo_status);
                                 $get_status->jo_status;
                                  $jocancelsatge = $get_status->jon_cancel_first_stage;
                                  $jocancelsecsatge = $get_status->jon_cancel_sec_stage;
                                 if(isset($get_status->jo_status)){
                                    $jostatus=$get_status->jo_status;
                                 }else{
                                   $jostatus=0;
                                 }
                                 
                                 ?>
                              <?php 
                                 if($jostatus=='1')
                                 {
                                 ?>
                              <span style="font-size:25px; color: #c23611;">Job Order Canceled</span>  
                              <?php 
                                 }
                                 else if($jostatus=='2'){?>
                              <span style="font-size:25px; color: #c23611;">Job Order CLOSED</span>  
                              <?php }else if($jocancelsatge=='1' && $jocancelsecsatge=='1') { 
                                 ?>
                              <button id="coll" class="btn btn-primary btn-xs" type="button" data-toggle="modal" data-target="#m"><strong>Job Order Cancel</strong></button>
                              <?php
                                 }else if($jocancelsatge=='2' || $jocancelsecsatge=='2'){
                                 
                                 ?> 
                              <span style="font-size:11px; color: #c23611;"> Approval rejected for job order cancel</span>  
                              <?php } ?>
                              <div class="modal fade" id="m" role="dialog">
                                 <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                          <h4 class="modal-title">Do you want to Cancel this JO ?</h4>
                                          <div class="modal-body">
                                             <Button type="button" name="cd_submit" class="btn btn-success"  data-toggle="modal" data-target="#n" data-dismiss="modal"> YES </Button>
                                             <Button type="button"  class="btn btn-success" data-dismiss="modal"> NO </Button>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="modal fade" id="n" role="dialog">
                                 <div class="modal-dialog">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <h4 class="modal-title"></h4>
                                          <div class="modal-body">
                                             <form method="post">
                                                <textarea name="cancel_msg" id="remrks_gvn" placeholder="Message" class="form-control" autocomplete="off" required></textarea><br>
                                                <input type="submit"  name="submit"  class="btn btn-success">
                                             </form>
                                             <Button type="button" class="close"  data-dismiss="modal">&times;</Button>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="unit_value">Project: </label>
                              <?php  
                                 $projnm = getDtls($con,'pname','prj_project','id',$ftobj->proj_id);
                                 echo $projnm;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="unit_value">Sub Project: </label>
                              <?php if(isset($ftobj->sub_proj_id)){ 
                                 $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$ftobj->sub_proj_id'") or die($con);
                                 $get_subprj = mysqli_fetch_object($get_subname);
                                 $sub_name =  $get_subprj->spname;
                                  echo $sub_name;
                                   } 
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="unit_value">Vender name:</label>
                              <?php 
                                 $vendor = getDtls($con,'vendor_name','prj_vendor','id',$ftobj->vendor);
                                  echo  $vendor;
                                 ?>
                           </div>
                        </div>
                        <div class="col-lg-3">
                        </div>
                        <div class="col-lg-3">
                        </div>
                     </div>
               </fieldset>
               <table class="table table-bordered"  id="table2excel">
               <thead>
               <tr>
               <th>SL. NO.</th>
               <th>BMS</th>
               <th>WORK DESC</th>
               <th>NO.OF UNITS</th>
               <th>Total VALUE</th>
               <th>COMPLETED</th>
               <th>PENDING</th>
               <th>COMP %</th>
               <th>PEND %</th>
               <th>VIEW</th>
               </tr>
               </thead>
               <tbody>
               <?php 
                  $jid = $_GET['id'];
                  $ftqry = mysqli_query($con,"SELECT x.*,z.* FROM `prj_joborder_req` x,`prj_joborder_req_dtls` z WHERE x.`jon` = '$jid' AND  x.`uniqval`=z.`uniqcode`");
                  
                  $i = 1;
                  while ($fetobj= mysqli_fetch_object($ftqry)) {
                  ?>                      
               <tr>
               <td><?php echo $i; ?></td>
               <td><?php 
                  $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetobj->bm' ");
                   $sub_bmsname = mysqli_fetch_object($wd);
                   echo $sub_bmsname->sub_bms; ?></td>
               <td><?php
                  $wd = mysqli_query($con,"SELECT alias_name FROM prj_sub_bms WHERE id = '$fetobj->bm' ");
                  $fwd = mysqli_fetch_object($wd);
                  echo $fwd->alias_name;
                  ?></td>
               <td><?php echo $fetobj->qty;?></td>
               <td><?php echo $fetobj->total; ?></td>
               <td>
               <?php 
                  $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$ftobj->proj_id' AND sub_prj_id = '$ftobj->sub_proj_id' AND vendor_name = '$ftobj->vendor' AND sub_work = '$fetobj->bm' AND jo_no='$id'");
                  // echo "SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$ftobj->proj_id' AND sub_prj_id = '$ftobj->sub_proj_id' AND vendor_name = '$ftobj->vendor' AND sub_work = '$fetobj->bm' AND jo_no='$id'";exit;
                  $workfth = mysqli_fetch_object($workqry);
                  if(isset($workfth->work)){
                  $value = $workfth->work;
                  }else{
                  $value = '0';
                  }
                  echo $value;
                  ?>
               </td>
               <td>
               <?php 
                  $pend = ($fetobj->total - $value);
                  echo $pend;
                  ?>
               </td>
               <td>
               <?php 
                  $workper = (($fetobj->total - $pend)/$fetobj->total)*100;
                  echo round($workper,2);
                  ?>
               </td>
               <td>
               <?php 
                  $pendper = ($pend/$fetobj->total)*100;
                  echo round($pendper,2);
                  ?>
               </td>
               <td nowrap style="text-align:center;">
               <a href="joborder_distwise_report.php?id=<?php echo $fetobj->jon ; ?>&sbid=<?php echo $fetobj->bm; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
               </td>
               </tr>
               </tr>   
               <?php $i++; } ?>
               </tbody>           
               </table>
               <?php 
        $get_appv = mysqli_query($con,"SELECT * FROM  prj_joborder_req where jon='$id'");
        $appvstatus = mysqli_fetch_object($get_appv);
        $app_first  = $appvstatus->jon_cancel_first_stage;
        $app_second  = $appvstatus->jon_cancel_sec_stage;
        if($app_first==0)
        {
         $appfirstid=array('18');
               $appsecondid=array();
        }
        else{
         $appfirstid=array('18');
               $appsecondid=array('1');
        }

         if((in_array($prsnid,$appfirstid) && $app_first==0) || (in_array($prsnid,$appsecondid) && $app_second==0)){
       ?>
             
               <div class="col-sm-12">
               <div class="row">
               <div class="col-sm-7 ">
               <ul class="nav nav-tabs tabtop">
               <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>
               <li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>
               </ul>
               </div>
               </div>
               </div>
               <div class="tab-content margin-tops">
               <div class="tab-pane fade in active" id="tab_default1">
               <div class="col-lg-12">
               <form method="post"> 
               <div class="col-lg-6">
               <div class="form-group"><br>
               <label for="pname">Message</label>
               <textarea name="reas"  class="form-control" required=""></textarea>
               </div>                       
               <?php
               
                  if($app_first  == '1'){ 
                             ?>
               <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>
               <?php }else{ ?>
               <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>
               <?php 
                  }
                  ?> 
               </div>
               </form>
               </div>
               </div>
               <div class="tab-pane fade in" id="tab_default3">
               <div class="col-lg-12">
               <form method="post" action="">
               <div class="col-lg-6">
               <div class="form-group"><br>
               <label for="pname">Message</label>
               <textarea name="reas"  class="form-control" required=""></textarea>
               </div>
               <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="reject" type="submit">REJECT</button>
               </div>
               </form>
               </div>
               </div>
               </div>
               <!-- //Body Ends Here -->      
               </div>
               <!-- /.row -->
            
      
            <?php } 
               if($jocancelsatge!='0')
                { 
               ?>
            
               <div class="table-responsive pt">
                  <table class="table table-bordered table-hover table-responsive">
                     <tbody>
                        <tr id="disp1">
                           <th>Sl. No</th>
                           <th>Status</th>
                           <th>By</th>
                           <th>Date</th>
                           <th>Messgae</th>
                        </tr>
                        <?php 
                           $resultapp = mysqli_query($con,"SELECT * from  jon_cancel_aprrove where jon_id='$id'");
                           $a=1;
                           while($ftchappv = mysqli_fetch_object($resultapp)){
                           
                           ?>
                        <tr>
                           <td><?=$a;?></td>
                           <td> 
                              <?php 
                                 if($ftchappv->status == '1'){
                                        echo "<b style='color:green;'>Passed</b>";
                                        }
                                       
                                   if($ftchappv->status == '2'){
                                          echo "<b style='color:green;'>Approve</b>";
                                     }
                                       if($ftchappv->status == '3'){
                                          echo "<b style='color:red;'>Rejected</b>";
                                     }
                                     if($ftchappv->status == '0'){
                                          echo "<b style='color:green;'>Raised</b>";
                                     }
                                 ?>    
                           </td>
                           <td><?=empname($con,$ftchappv->approve_by)?></td>
                           <td><?=$ftchappv->approve_date;?></td>
                           <td><?=$ftchappv->dtlmsg;?></td>
                        </tr>
                         <?php 
                        $a++;
                         }
                         ?>
                     </tbody>
                  </table>
               </div>
           
            <?php 
          
            }
           ?>
            <!-- //Body Ends Here -->      
         </div>
         </div>
         <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
      </div>
        <!-- /#wrapper -->      
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
