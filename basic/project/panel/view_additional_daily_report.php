<?php error_reporting(E_ERROR | E_PARSE);?>
<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
//require_once('function.php'); 
include_once('../../approvalmatrixfunction.php');

//$type=$_GET['type'];  

if (isset($_POST['approve'])) // Status query
{
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
  $menuid=$_POST['menuid'];
  $status=$_POST['status'];
  $precustage=$_POST['precustage'];
  $prenxtstage=$_POST['prenxtstage'];
  $apprdate=date('Y-m-d H:i:s');
  //$totalstage=$_POST['totalstage'];
  $unique_id=$_POST['unique_id'];
  $creator=$sessionid;
  $created_on = date('Y-m-d H:i:s');

  $menuurl="project/panel/all_job_order_list.php";
  $menuid=getMenuById($con,$menuurl);
  $current_stage=$_POST['precustage'];
  $next_stage=$current_stage+1;

 $totalstage=getTotalapprovalstage($con,$menuid);

 if($totalstage==$next_stage || $next_stage>$totalstage)
 {
   $approve='1';
   $his_appv='1';
 }
 else{
   $approve='2';
   $his_appv='2';
 }
  $approval_sqry1 = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."' ");
  $getapproval1=mysqli_fetch_object($approval_sqry1);
  $parent_id1 = $getapproval1->id;
  $approve_status = getdynamicRemarks($con,$parent_id1,$next_stage);
  $color="";
  if($approve_status == ""){
    $approval_stgqry = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '".$parent_id1."' AND Stage_no='0' ");
    $approval_stgval=mysqli_fetch_object($approval_stgqry);
    $aprv_sts1 = $approval_stgval->remarks;  
  }else{
    $aprv_sts1=$approve_status;
  }
//  $stats=  payliststatus($con,$menuid,$next_stage,$approve);
//  $approve_status=$stats[0];
//  $color=$stats[1];

$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
$efqcr = mysqli_query($con, $eqcr);
$egqcr = mysqli_fetch_object($efqcr);
$creatornm = $egqcr->fullname;

  $querydt = "UPDATE `prj_adj_job_dpr_work` SET `status`='$approve',`currentapprovalstage` = '$next_stage' WHERE unique_id = " . $unique_id . "";
  $sqldt = mysqli_query($con, $querydt);
  
  $querydpr = "UPDATE `prj_dpr_approval` SET `status`='$approve' WHERE unique_id = " . $unique_id . "";
  $sqldt = mysqli_query($con, $querydpr);

  $query = "INSERT INTO `prj_dpr_approval_details`(`unique_id`,`approved_by`,`approval_date`, `message`,`status`,`approve_status`,`color`) VALUES ('$unique_id','$sessionid','$apprdate','$dtls_msg','$his_appv','$aprv_sts1','$color')";
  $sql = mysqli_query($con, $query);

  echo '<script>location.href="all_approval_job_order_list.php"</script>';

}

if (isset($_POST['cancel'])) // Status query
{
//echo "hii";exit;

$created_on = date('Y-m-d H:i:s');
$dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
$sessionid = $_SESSION['ERP_SESS_ID'];
$apprdate=date('Y-m-d H:i:s');
$unique_id=$_POST['unique_id'];

$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
$efqcr = mysqli_query($con, $eqcr);
$egqcr = mysqli_fetch_object($efqcr);
$creatornm = $egqcr->fullname;

$querydt = "UPDATE `prj_adj_job_dpr_work` SET `status`='6' WHERE unique_id = " . $unique_id . "";
$sqldt = mysqli_query($con, $querydt);

$querydpr = "UPDATE `prj_dpr_approval` SET `status`='6' WHERE unique_id = " . $unique_id . "";
$sqldt = mysqli_query($con, $querydpr);

$query = "INSERT INTO `prj_dpr_approval_details`(`unique_id`,`approval_date`, `approved_by`,`status`,`approve_status`,`color`,`message`) VALUES ('$unique_id','$apprdate','$sessionid','6','Reject','color:Red','$dtls_msg')";
$sql = mysqli_query($con, $query);

echo '<script>location.href="all_approval_job_order_list.php"</script>';

}

if(isset($_POST['recheck']))
{

  $created_on = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $apprdate=date('Y-m-d H:i:s');
  $unique_id=$_POST['unique_id'];

  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;

  $querydt = "UPDATE `prj_adj_job_dpr_work` SET `status`='3' WHERE unique_id = " . $unique_id . "";
  $sqldt = mysqli_query($con, $querydt);
  
    $querydpr = "UPDATE `prj_dpr_approval` SET `status`='3' WHERE unique_id = " . $unique_id . "";
    $sqldt = mysqli_query($con, $querydpr);

  $query = "INSERT INTO `prj_dpr_approval_details`(`unique_id`,`approval_date`, `approved_by`,`status`,`approve_status`,`color`,`message`) VALUES ('$unique_id','$apprdate','$sessionid','3','Recheck','color:purple','$dtls_msg')";
  $sql = mysqli_query($con, $query);

  echo '<script>location.href="all_approval_job_order_list.php"</script>';
} 

 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Daily Report: Suryam Group</title>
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
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<link href="../../css/lightbox.css" rel="stylesheet">
		<script src="../../js/lightbox.js"></script>
		<script>
		    lightbox.option({
		      'resizeDuration': 200,
		      'wrapAround': true
		    })
		</script>
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
	body{
		background-color: white !important;
	}
</style>
<style>
  .custom-table {
    overflow-x: auto;
    display: block;
    width: 100%;
  }
</style>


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
                        <center><h5 class="page-header" style="color: brown;font-weight: bolder;">ADDITIONAL WORK REPORT DETAILS</h5></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>	   
                <!-- /.row -->

       <!--  VIEW ALL DETAILS STARTS FROM HERE... -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span><br>	

            <?php
              // $dpr_id = $_GET['id'];
              // $work = mysqli_query($con, "SELECT `dpr_value`,`unique_id` FROM `prj_dpr_work` WHERE `id` = $dpr_id AND `status` = '1'");
              // $dpr_value = mysqli_fetch_object($work); 
              // $work_val = $dpr_value->dpr_value;
              //echo $work_val;

            ?>
            <fieldset>
          <legend><h5><b>Work Details:-</b></h5></legend>
            <div class="custom-table">
                    <table class="table table-bordered table-hover" style="border: 3px double cadetblue;">
                      <thead>
                        <tr>
                            <th>J.O. Date</th>
                            <th>J.O. No</th>
                            <th>Project Name</th>
                            <th>Sub Project Name</th>
                            <th>Vendor Name </th>
                            <th>BMS</th>
                            <th>Work Details</th>
                            <th>Total Unit</th>
                            <th>Complete Unit</th>
                            <th>Work Value</th>  
                            <th>Work Percent</th>  
                            <th>Individual Unit Value</th>  
                            <th>Submitted By</th> 
                            <th>Status</th>
                            <th>Pending With</th>
                            <th>Approved By</th> 
                            <th>Approval Date</th> 
                            <th>Attachment</th> 
                        </tr>
                      </thead>

                      <?php 
                        $id=$_GET['id'];
                        $sql_fetch = mysqli_query($con,"SELECT prj_adj_job_subwork.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_project.id as pjid,prj_subproject.spname,prj_sub_bms_rate.sub_bms,prj_sub_bms_rate.alias_name,prj_sub_bms_rate.id as bmid,mstr_emp.fullname,prj_adj_job_dpr_work.status as aprvsts,prj_adj_job_dpr_work.currentapprovalstage,prj_adj_job_dpr_work.totalapprovalstage,prj_adj_job_dpr_work.nextapprovalstage,prj_adj_job_dpr_work.report_submit_by FROM prj_adj_job_subwork
                        LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
                        LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
                        LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
                        LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
                        LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
                        LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work WHERE prj_adj_job_subwork.id='$id'");

                        $cnt =1;

                        while($fetchp = mysqli_fetch_object($sql_fetch)){
                          $prj_id = $fetchp->project_name;/// project id 
                          $subprj_id = $fetchp->sub_prj_id; /// sunproject id
                          $created_by_id = $fetchp->report_submit_by;
                          $empid=$fetchp->report_submit_by;
                          $dptid= getdeptid($con,$created_by_id);
                          $stage_no=$fetchp->currentapprovalstage;

                            $approvename="SELECT mstr_emp.fullname as approvername,prj_dpr_approval_details.* FROM prj_dpr_approval_details
                                       LEFT JOIN mstr_emp ON mstr_emp.id = prj_dpr_approval_details.approved_by 
                                       WHERE prj_dpr_approval_details.unique_id=" . $fetchp->unique_id . " ORDER BY prj_dpr_approval_details.id DESC";
                           $apprvsql=mysqli_query($con,$approvename);
                           $apprvqry=mysqli_fetch_object($apprvsql);

                           $menulink = "project/panel/all_job_order_list.php";
                           $menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
                           $menudetails = mysqli_query($con,$menudlt);
                           $menudetls=mysqli_fetch_object($menudetails);
                           $menuid =  $menudetls->id;
                           $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."' ");
                           $getapproval=mysqli_fetch_object($approval_sqry);
                           $parent_id = $getapproval->id;
                       
                           $approval_sqryd = "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id'  ORDER BY id DESC";
                           $approval_sqrydtls = mysqli_query($con,$approval_sqryd);
                      ?>    
                            
                            <tbody>
                              <tr>
                                    <td><?php echo $fetchp->created_on; ?></td> 
                                    <!--<td><?php //echo $fetchp->jo_no; ?></td>-->
                                    <td class="openjobordermodal" data-toggle="modal" data-target="#joborderopenmodal"  data-jobid="<?php echo $fetchp->jo_no; ?>" style="color:#0000FF; cursor:pointer; font-size:14px;font-weight: 900;">
                                          <?php echo $fetchp->jo_no; ?>
                                    </td>
                                    <td><?php echo $fetchp->pname; ?></td>
                                    <td><?php echo $fetchp->spname; ?></td>
                                    <td><?php echo $fetchp->vendname;?></td>
                                    <?php 
                                        if($fetchp->ptype == "1" || $fetchp->ptype == "5"){
                                          $qry3="SELECT prj_sub_bms.sub_bms, prj_sub_bms.alias_name FROM prj_adj_job_subwork 
                                          LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_adj_job_subwork.sub_work 
                                          WHERE prj_adj_job_subwork.sub_work = '$fetchp->sub_work'";
                                          $res3 = mysqli_query($con,$qry3);
                                          $sqlptype=mysqli_fetch_object($res3);
                                          $subbms=$sqlptype->sub_bms;
                                        }else{
                                          $subbms=$fetchp->sub_bms;
                                        }
                                    ?>
                                    <td><?php echo $subbms; ?></td>
                                    <td> <?php 
                                    if($fetchp->ptype == "1" || $fetchp->ptype == "5"){
                                          echo $sqlptype->alias_name;
                                        }else{
                                           echo $fetchp->alias_name;
                                        }  
                                        ?></td>
                                    <td><?php echo $fetchp->total_unit; ?></td>
                                    <td><?php echo $fetchp->wrkng_unit; ?></td>
                                    <td><?php echo $fetchp->work_value; ?></td>
                                    <td><?php echo $fetchp->work_percent; ?></td>
                                    <?php
                                    $sumval="SELECT SUM(total) as wpvlu,qty FROM prj_joborder_req_dtls
                                    LEFT JOIN prj_joborder_req ON prj_joborder_req.uniqval = prj_joborder_req_dtls.uniqcode  
                                    WHERE prj_joborder_req.proj_id= '$fetchp->pjid' AND prj_joborder_req_dtls.bm='$fetchp->bmid' AND prj_joborder_req.jon='$fetchp->jo_no'";
                                    $sumvalqry=mysqli_query($con,$sumval);
                                    $sumvalue=mysqli_fetch_object($sumvalqry);
                                    ?>
                                    <td><?php echo $sumvalue->wpvlu/$sumvalue->qty; ?></td>
                                    <td><?php echo $fetchp->fullname; ?></td>
                                    
                                    <td>
                                        <?php 
                                        $approval="SELECT `status` FROM prj_dpr_approval_details WHERE prj_dpr_approval_details.unique_id='$fetchp->unique_id'";
                                        $apprvalqry=mysqli_query($con,$approval);
                                        $apprvsql=mysqli_fetch_object($apprvalqry);
                                        $apval_status=$fetchp->aprvsts;
                                        // $stats=  payliststatus($con,$menuid,$fetchp->currentapprovalstage,$fetchp->aprvsts);
                                          $get_count = mysqli_num_rows($apprvalqry);
                                        if($get_count > 0){
                                            $status =  getstatus($con,'prj_dpr_approval_details','unique_id',$fetchp->unique_id,'approve_status','status');
                                                    $color = 'color:blue';
                                        }else{
                                            if($fetchp->aprvsts =='0'){
                                                $status = "Request Raised";
                                                $color = 'color:Orange';

                                            }elseif($fetchp->aprvsts =='1'){
                                                $status = "Approved";
                                                $color = 'color:Green';
                                            }
                                            
                                        }
                                               
                                        echo "<b style='".$color."'>".$status."</b>";
                                        ?>
                                    </td>
                                     <td>
                                        <?php 
                                            if ($fetchp->aprvsts == 0 || $fetchp->aprvsts == 2) {
                                        $data =  payliststatuswith($con, $menuid,$fetchp->currentapprovalstage,$fetchp->aprvsts,$prj_id,$subprj_id,$dptid, '', $empid);
                                                $color = 'color:Red';
                                            } else {
                                                $data = statuswithother($con, 'prj_dpr_approval_details', 'unique_id',$fetchp->unique_id,$fetchp->aprvsts,'approved_by');
                                                $color = 'color:Green';
                                            } 
                                       ?>
                                       <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                    </td>
                                    <td><?php
                                            if(isset($apprvqry->approvername))
                                                  echo $apprvqry->approvername; ?>
                                    </td>
                                    <td><?php
                                     if(isset($apprvqry->approval_date))
                                     echo $apprvqry->approval_date; ?></td>
                                   <td>
                                        <?php $sql2 = "SELECT x.* FROM `prj_adj_job_sitepic` x  WHERE x.`unique_id`='$fetchp->unique_id' ";
                                        $res2 = mysqli_query($con, $sql2);
                                        while($row2 = mysqli_fetch_object($res2)){ 
                                        if($row2->site_pic!=''){
                                        ?>
                                            <a href="sitepic/<?php echo $row2->site_pic;?>" target="_blank">
                                          <?php //echo $pgq->id; ?>
                                            <?php echo $row2->site_pic; ?></a><br>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </td>
                              </tr>
                            </tbody>
                        
                        <?php
                          $cnt++; 
                          } ?>

                    </table></div>
                  </fieldset><br>

                  
          

        <fieldset>
            <legend><h5><b>Employee Remarks:-</b></h5></legend>
            <div class="col-lg-4">  
              <div class="form-group">
                <label for="remarks">Remarks: </label>
                <?php 
                  $reid = $_GET['id'];
                  $remark = mysqli_query($con,"SELECT work_remark from `prj_adj_job_subwork` WHERE id = '$reid'");
                  $fetchr = mysqli_fetch_object($remark);
                  echo $fetchr->work_remark;

                ?>
              </div>
            </div>

            <?php
                    $menulink = "project/panel/all_job_order_list.php";
                    $menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
                    $menudetails = mysqli_query($con,$menudlt);
                    $menudetls=mysqli_fetch_object($menudetails);
                    $menuid =  $menudetls->id;
                    $sql4="SELECT prj_adj_job_subwork.*,prj_adj_job_dpr_work.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,mstr_emp.fullname FROM prj_adj_job_subwork
                    LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
                    LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
                    LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
                    LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
                    LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
                    LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work WHERE prj_adj_job_subwork.id='$id'";

                    $sql_fetch1 = mysqli_query($con,$sql4);
                    $fetchdata = mysqli_fetch_object($sql_fetch1);
                    $sessionid =  $_SESSION['ERP_SESS_ID'];
                    $emptype =  '';
                    $totalstage =  $fetchdata->totalapprovalstage;
                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
                    $getapproval = mysqli_fetch_object($approval_sqry);
                    $parent_id = $getapproval->id;
                    $totalstg="SELECT stage_id from module_approval_employee_details WHERE `main_parent_id`='$parent_id'";
                    $totalstgqry=mysqli_query($con,$totalstg);
                    $totalstages=mysqli_num_rows($totalstgqry);

                    $currentstage =  $fetchdata->currentapprovalstage;
                    $nextstage =  $fetchdata->nextapprovalstage;
                    $status = $fetchdata->status;
                    $menuid=$menuid;
                    $app_first=$fetchdata->status;

                     // $appfirstid =  getapprover($con,$menuid,$currentstage,$status,'','');
                     //echo $prj_id;exit;
                      $appfirstid =  getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$dptid,'',$created_by_id);
                      $approver=explode(',', $appfirstid);
                      //print_r($approver);
                       if((in_array($sessionid,$approver) && $app_first==0) || (in_array($sessionid,$approver) && $app_first==2) ){
                    ?>
                    <form method="post" action="" name="apprvform" onsubmit="return validateForm();"> 
                      <div class="form-group"><br>
                          <label for="pname">Message</label>
                        
                        <textarea  class="form-control" name="reas" id="reas" style="width: 70%;"></textarea>
                        <div id="error3" style="color:red;"></div>
                    </div> 
                    <div>
                    <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit" onclick="return confirm('Are you sure to Approve?');">APPROVE</button>
                    <button  class="btn btn-danger btn-xs" style="font-weight: bold;"  name="cancel" type="submit" onclick="return confirm('Are you sure to Reject?');">REJECT</button>
                    <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck" type="submit" onclick="return confirm('Are you sure to Recheck?');">RECHECK</button>
                    
                    <input type="hidden" name="job_order_id" value="<?php echo $fetchdata->id; ?>">
                    <input type="hidden" name="menuid" value="<?php echo $menuid; ?>">
                    <input type="hidden" name="status" value="<?php echo $status; ?>">
                    <input type="hidden" name="precustage" value="<?php echo $currentstage; ?>">
                    <input type="hidden" name="prenxtstage" value="<?php echo $nextstage; ?>">
                    <input type="hidden" name="totalstage" value="<?php echo $totalstage; ?>">
                    <input type="hidden" name="creator" value="<?php echo $sessionid; ?>">
                    <input type="hidden" name="unique_id" value="<?php echo $fetchdata->unique_id; ?>">
                    <input type="hidden" name="type" value="<?php echo "APPROVE"; ?>">

                    <!-- <a href="view_additional_daily_report.php?job_order_id=<?php echo $fetchdata->id; ?>&menuid=<?=$menuid?>&status=<?=$status?>&precustage=<?=$currentstage?>&prenxtstage=<?=$nextstage?>&totalstage=<?=$totalstages?>&creator=<?=$sessionid?>&unique_id=<?php echo $fetchdata->unique_id; ?>&type=<?php echo "APPROVE"; ?>">
                    <button type="button" class="btn btn-success btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Approve?');">Approve</button>
                    </a>
                    <a href="view_additional_daily_report.php?job_order_id=<?php echo $fetchdata->id; ?>&menuid=<?=$menuid?>&status=<?=$status?>&precustage=<?=$currentstage?>&prenxtstage=<?=$nextstage?>&totalstage=<?=$totalstages?>&creator=<?=$sessionid?>&unique_id=<?php echo $fetchdata->unique_id; ?>&type=<?php echo "CANCEL"; ?>">
                    <button type="button" class="btn btn-warning btn-xs" style="font-weight: bold;"onclick="return confirm('Are you sure to Reject?');">Reject</button>
                    </a> -->
                    </div>
                    </form>
                  <?php } ?>
        </fieldset>
      

        </tbody>


          </table>
                <table class="table table-bordered table-hover table-responsive">
                        <tbody><tr id="disp1">
                          <th>Sl. No</th>
                          <th>Status</th>
                          <th>By</th>
                          <th>Date</th>
                          <th>Messgae</th>  
                        </tr>
                    <?php 
                      $uniq_id=$_GET['uniq_id'];
                      $resqry="SELECT * from prj_dpr_approval_details where unique_id='$uniq_id'";
                      $resultapp = mysqli_query($con,$resqry);
                      $a=1;
                      while($ftchappv = mysqli_fetch_object($resultapp)){
                        //print_r($ftchappv);

                    ?>  
                        <tr>
                          <td><?=$a;?></td>
                          <td> 
                            <?php 
                              echo "<b style='".$ftchappv->color."'>".$ftchappv->approve_status."</b>";
                            ?>    
                          </td>
                          <td>
                               <?php $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchappv->approved_by' and `status`='1' ");
                                    $fthst = mysqli_fetch_object($splyqr);
                                    echo $fthst->fullname; ?>
                          </td>
                          <td><?=$ftchappv->approval_date;?></td>
                          <td><?=$ftchappv->message;?></td>
                  </tr>
          <?php 
          $a++;
          }
          ?>
          </tbody>

            </table>
          	</div>
        </div>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- job order modal -->
       <div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Job Order Details</h4>
               </div>
               <div class="modal-body jobodermodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
        <!-- /#wrapper -->
        <script>
            function validateForm()
            {
              let x = document.forms["apprvform"]["reas"].value;
                if (x == "") {
                  document.getElementById("error3").innerHTML="Pleae fill your Message First";
                  return false;
                }
              

            }
            
            $('.openjobordermodal').on('click',function() {
               var jobid = $(this).data("jobid");
               //alert(jobid);
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                     data: { jobid : jobid },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#joborderopenmodal").find(".jobodermodal").empty();
                       $("#joborderopenmodal").find(".jobodermodal").append(html);
                    },
                 });
            });
        </script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
