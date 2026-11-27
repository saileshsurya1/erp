<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
   include_once('../workflownotif.php');
   error_reporting(0);
    ?>
    <script>
    function showError(message) {
        alert(message);
    }
</script>

<style>
    .error-span {
        cursor: pointer;
    }
</style>    
<?php
$ip = $_SERVER['REMOTE_ADDR'];
function getDistance($lat1, $lon1, $lat2, $lon2) {

  $pi80 = M_PI / 180;
  $lat1 *= $pi80;
  $lon1 *= $pi80;
  $lat2 *= $pi80;
  $lon2 *= $pi80;

  $r = 6372.797; // mean radius of Earth in km
  $dlat = $lat2 - $lat1;
  $dlon = $lon2 - $lon1;
  $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $km = $r * $c;

  //echo '<br/>'.$km;
  return $km;
}
    $erpid = $_SESSION['ERP_SESS_ID'];
         
         $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
         
         $res = mysqli_fetch_object($qry);
         
         $m_ref = $res->mstr_ref_id;
         
         if($m_ref == 0)
         {
          $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");
         } 
         else 
         {
          $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");
         }
         $afmstrdata =mysqli_fetch_object($ftchmstrdata);
         $get_adminvalue=$user='';
         if ( ($afmstrdata->loc_type=="office"))
         
         {
          $get_adminvalue =$_SESSION['ERP_SESS_ID']; 
          }
         if ($afmstrdata->loc_type=="project")
         {
           $user=$_SESSION['ERP_SESS_ID'];
         }
           $approved_on = date('Y-m-d H:i:s');

        if (isset($_POST['approve_btn']) && (isset($_POST['Present'])||isset($_POST['FirstHalf'])|| isset($_POST['SecondHalf'])!="" )) 
        {
          $getid=$_POST['id'];
          $pdate=$_POST['pdate'];
          $created_by=$_POST['created_by'];

          $query =mysqli_query($con, "UPDATE `special_case_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve']."',`approval_date`='$approved_on',`ip_address`='$ip' WHERE `status`!='3' AND pdate='$pdate' AND  created_by='$created_by' ");

          $sqls=mysqli_query($con,"SELECT * FROM special_case_dpr where id=$getid");
          $data=mysqli_fetch_object($sqls);
          $created_ide=$data->created_by;
          $qrys = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$created_ide'");
         $ress = mysqli_fetch_object($qrys);
         $m_refs = $ress->mstr_ref_id;
          if($m_refs == 0){
    $ftchmstrdata = mysqli_query($con,"SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`id` = y.`emp_name` AND x.`id` = '$created_ide'");
} else{
    $ftchmstrdata = mysqli_query($con,"SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`mstr_ref_id` = y.`ref_id` AND y.`ref_id` = '$m_refs'");
}
        $afmstrdata = mysqli_fetch_object($ftchmstrdata);

        $emp_srvc_reg_id = $afmstrdata->id;
        $location = $afmstrdata->location_id;
        $dept_id = $afmstrdata->department_id;
        $dept_head = $afmstrdata->dept_head;
        $pdate=$data->pdate;

          $query_user_reviews = mysqli_query($con, "UPDATE `special_case_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '$getid' AND  `userID`='admin' " );

          if(isset($_POST['Present']) && $_POST['Present'] == 'Present')
                   {
          $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' ");
                   }
          if(isset($_POST['FirstHalf']) && $_POST['FirstHalf'] == 'FirstHalf')
                   {
          $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' ");
                   }
          if(isset($_POST['SecondHalf']) && $_POST['SecondHalf'] == 'SecondHalf')
                  {
          $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' ");
                 }
                 $check_leave = mysqli_query($con, "SELECT x.dated as h_date, y.dated as a_date 
FROM hr_holidays z
INNER JOIN hr_common_holidays x ON z.unique_id = x.unique_id 
LEFT JOIN hr_addional_holidays y ON z.id = y.holiday_id 
LEFT JOIN hr_location w ON w.id = z.office 
WHERE (x.dated = '$pdate' OR y.dated = '$pdate') AND z.office = '$location'");

 $check_row = mysqli_num_rows($check_leave); // Check the number of rows returned by the query

 $dayOfWeek = date('w', strtotime($pdate));

if ($dayOfWeek == '0' || $check_row != '0') {
    include_once("dpr_cl.php");
}
             $abc=mysqli_query($con,"SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_ide'");
             $def=mysqli_fetch_object($abc);
             $lat=$def->upstoppage_lat;
             $long=$def->upstoppage_lng;
             $sst = mysqli_query($con, "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'");
             $amount = "";
             $created_id ="1";
             $apprv_id = $data->created_by;
             $msg = "Your DPR Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate;
             $page_url = "DPR_special_case/alldpr.php";
             sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
                        // include_once("dpr_cl.php");

           if(($_GET['ex']=='1'))
             {
              echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
             }
            elseif (($_GET['dprsearch']==NULL))
                     {    
               echo '<script>location.href="alldpr.php"</script>';
                     }
            else
              {
             echo '<script>history.go(-2)</script>';
               }
             }
if (isset($_POST['approve_btn_aftrp'])) 
        {
          $getid=$_POST['id'];
          $pdate=$_POST['pdate'];
          $created_by=$_POST['created_by'];
          $query =mysqli_query($con, "UPDATE `special_case_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve_aftrp']."' ,`approval_date`='$approved_on',`apprv_type`='1',`ip_address`='$ip' WHERE `status`!='3' AND pdate='$pdate' AND  created_by='$created_by' ");
          $sqls=mysqli_query($con,"SELECT * FROM special_case_dpr where id=$getid");
          $data=mysqli_fetch_object($sqls);
          $created_ide=$data->created_by;
          $pdate=$data->pdate;
          $query_user_reviews = mysqli_query($con, "UPDATE `special_case_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '$getid' AND  `userID`='admin' " );
             $abc=mysqli_query($con,"SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_ide'");
             $def=mysqli_fetch_object($abc);
             $lat=$def->upstoppage_lat;
             $long=$def->upstoppage_lng;
             $sst = mysqli_query($con, "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'");
             $amount = "";
             $created_id ="1";
             $apprv_id = $data->created_by;
             $msg = "Your DPR Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate;
             $page_url = "DPR_special_case/alldpr.php";
             sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created_id);
           if(($_GET['ex']=='1'))
             {
              echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
             }
            elseif (($_GET['dprsearch']==NULL))
                     {    
               echo '<script>location.href="alldpr.php"</script>';
                     }
            else
              {
             echo '<script>history.go(-2)</script>';
               }
             }

         if (isset($_POST['review_btn'])) //for admin
         {
          $getid=$_POST['id'];
          $pdate=$_POST['pdate'];
          $created_by=$_POST['created_by'];
          $reviewadmin = mysqli_real_escape_string($con, $_POST['comment_review']);

          $query1 =mysqli_query($con, "UPDATE `special_case_dpr` set `status`='2',`ip_address`='$ip' WHERE `status`='0' AND pdate='$pdate' AND  created_by='$created_by' ");
          $query_user_review = mysqli_query($con, "UPDATE `special_case_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '$getid' AND `userID`='user' " );
           $sqls=mysqli_query($con,"SELECT * FROM special_case_dpr where id=$getid");
           $data=mysqli_fetch_object($sqls);
            $pdate=$data->pdate;
           $review_qry = mysqli_query($con,"INSERT INTO special_case_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid', '".$_SESSION['ERP_SESS_ID']."', '$reviewadmin', 'admin') ");
           $amount = "";
           $created_id = "1";
           $apprv_id = $data->created_by;
           $msg = "Your DPR Request for Date ". $pdate  ." is Reviewed By ".$_SESSION['ERP_SESS_FULLNAME'] ." ";
           $page_url = "DPR_special_case/alldpr.php";
           sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
           if(($_GET['ex']=='1'))
               {
                echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
               }
           elseif (($_GET['dprsearch']==NULL) && ($review_qry==true)){    
           echo '<script>location.href="alldpr.php"</script>';
            }
            else{
               echo '<script>history.go(-2)</script>';
            }
           }
            if (isset($_POST['review_user_submit'])) //for user
            {
            $getid=$_POST['main_user'];
            $pdate=$_POST['pdate'];
            $created_by=$_POST['created_by'];
            $review = mysqli_real_escape_string($con, $_POST['user-review']);
            $updt_read_sts = mysqli_query($con, "UPDATE `special_case_dpr_admin_review` set `read_status`='1'  WHERE  `dpr_id` = '$getid' AND `userID`='admin' " );
            $sqls=mysqli_query($con,"SELECT * FROM special_case_dpr where id=$getid");
            $data=mysqli_fetch_object($sqls);
            $pdate=$data->pdate;
            $review_user_qry = mysqli_query($con,"INSERT INTO special_case_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid','".$_SESSION['ERP_SESS_ID']."', '$review', 'user') ");
             $amount = "";
            $apprv_id = "1";
            $created_id = $data->created_by;
            $msg = "This DPR Request is Reviewed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ".  $pdate  ." " ;
             $page_url = "DPR_special_case/alldpr.php";
            sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);
            if(($_GET['ex']=='1'))
                  {
                   echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
                  }
            elseif (($_GET['dprsearch']==NULL) && ($review_user_qry==true)){    
            echo '<script>location.href="alldpr.php"</script>';
            }
            else{
                  echo '<script>history.go(-2)</script>';
               }
            }
            if (isset($_POST['cancel_btn'])) 
            {
            $getid=$_POST['id'];
            $pdate=$_POST['pdate'];
            $created_by=$_POST['created_by'];
            $query =mysqli_query($con, "UPDATE `special_case_dpr` set `status`='3' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_cancel']."' ,`approval_date`='$approved_on',`ip_address`='$ip' WHERE pdate='$pdate' AND  created_by='$created_by' ");
            $sqls=mysqli_query($con,"SELECT * FROM special_case_dpr where id=$getid");
            $data=mysqli_fetch_object($sqls);
            $pdate=$data->pdate;
            $created_ide=$data->created_id;
            $query_user_reviews = mysqli_query($con, "UPDATE `special_case_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '$getid' AND `userID`='admin' " );
            $amount = "";
            $created_id = "1";
            $apprv_id = $data->created_by;
            $msg = "Your DPR Request is Rejected By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate  ." " ;
            $page_url = "DPR_special_case/alldpr.php";
            sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created_id);
            if(($_GET['ex']=='1'))
                  {
                   echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
                  }
            elseif (($_GET['dprsearch']==NULL)){    
            echo '<script>location.href="alldpr.php"</script>';
            }
            else{
                  echo '<script>history.go(-2)</script>';
               }
            }
               ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>SPecial Case DPR Approval: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="../css/custom-menu.css">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <style type="text/css">
          #map-layer {
          max-width: 382px;
          min-height: 450px;
          position: relative;
        }
        /* === scroll css start === */
        .scroll-sm::-webkit-scrollbar {
          width: 8px !important;
          height: 8px !important;
        }

        .scroll-sm::-webkit-scrollbar-thumb {
          background-color: #b1b3b8;
        }

        .scroll-sm::-webkit-scrollbar-thumb:hover {
          background-color: #7e7d7d;
        }

        .scroll-sm::-webkit-scrollbar-track {
          background-color: #d6d9de;
        }

        /* === scroll css end === */
        </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">   
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder text-center">SPECIAL CASE DPR APPROVAL
                        <span class="float-right list_icon mt-1">
                            <a href="##" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                     </h4>
                  </div>
              </div>
               <?php  
                  $id=$_GET['id'];
                  $created_by=$_GET['created_by'];
                  $ldate=$_GET['pdate'];
                  $getDt=mysqli_query($con,"SELECT * FROM special_case_dpr WHERE `created_by`='$created_by' AND `pdate`='$ldate' ORDER BY id DESC");
                  $mygetDt=mysqli_fetch_object($getDt);
                  $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->created_by."' ");
                  $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                  ?>
               <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-danger">
                       
                         <div class="panel-heading clearfix">
                         <h4 class="fw-bolder modal-title mr-3 pull-left text-center w-100">
                             <?php echo $fetch_apprv_name->fullname . " (" . date("d-m-Y", strtotime($ldate)) . ")"; ?>
                        </h4>

                    <?php
                     $getatt=mysqli_query($con,"SELECT in_status,in_app_status,out_status,out_app_status FROM `hr_attendance_mstr` WHERE pdate='$ldate' AND mstr_emp_id='$created_by'");
                     $getatt_dtls=mysqli_fetch_object($getatt);

                     if($getatt_dtls->in_status== '1' && $getatt_dtls->in_app_status== '1' && $getatt_dtls->out_status== '1' && $getatt_dtls->out_app_status== '1'){
                      ?>
                      <p class="fw-bolder pt-1">Present</p>
                   <?php   }if($getatt_dtls->in_status== '0' && $getatt_dtls->in_app_status== '0' && $getatt_dtls->out_status== '1' &&       $getatt_dtls->out_app_status== '1'){
                     ?>
                     <p class="fw-bolder pt-1">SecondHalf Present</p>
                     <?php }if($getatt_dtls->in_status== '1' && $getatt_dtls->in_app_status== '1' && $getatt_dtls->out_status== '0' && $getatt_dtls->out_app_status== '0'){
                      ?>
                      <p class="fw-bolder pt-1">FirstHalf Present</p>
                     <?php }if($getatt_dtls->in_status== '0' && $getatt_dtls->in_app_status== '0' && $getatt_dtls->out_status== '0' && $getatt_dtls->out_app_status== '0'){
                      ?>
                      <p class="fw-bolder pt-1">Absent</p>
                     <?php                     
                        }
                      ?>
                   <?php  if($mygetDt->apprv_type=='1' && $getatt_dtls->in_status== '0' && $getatt_dtls->in_app_status== '0' && $getatt_dtls->out_status== '0' && $getatt_dtls->out_app_status== '0'){?><p style="text-align:right;"><b>DPR approved after attendance  processing, So your Attendance is marked as absent in ERP.</b></p><?php } ?>
               </div>
                        <div class="panel-body">
                           <div class="tab-content">
                              <div class="tab-pane fade in active">
                                   <?php
                                    $xyz=mysqli_query($con,"SELECT * FROM `special_case_dpr`  WHERE `created_by`='$created_by' AND `pdate`='$ldate'  ORDER BY `id` DESC ");
                                    while($abc=mysqli_fetch_object($xyz)){
                                    
                                    ?> 
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                                       <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="unit_value">Work Details: </label>
                                                <?php if(isset($abc->workdtls)){ echo $abc->workdtls; } ?>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="unit_value">Created date: </label>
                                                <?php if(isset($abc->created_on)){  echo date('d-m-Y H:i:s A', strtotime($abc->created_on)); } ?>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="unit_value">Status: </label>
                                                <?php
                                                   if($abc->approve_status==1){
                                                    echo "<b style='color:green;'>Approved</b>";
                                                   }
                                                   
                                                   if($abc->approve_status==0){
                                                    echo "<b style='color:red;'>Pending</b>";
                                                   }
                                                   if($abc->approve_status==3){
                                                    echo "<b style='color:blue;'>Recheck</b>";
                                                   }
                                                   if($abc->approve_status==6){
                                                    echo "<b style='color:#e60b7c;'>Rejected </b>";
                                                   }
                                                   if($abc->approve_status==4){
                                                    echo "<b style='color:#0b83e6;'>Hold </b>";
                                                   }
                                                   
                                                ?>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="bg-dark m-0 mb-2 row">
                                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                             <h4 class="fw-bolder">Photo Before Work</h4>
                                          </div>
                                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                             <h4 class="fw-bolder">Photo After Work</h4>
                                          </div>
                                       </div>
                                       <div class="row">
                                          <div class="clearfix"></div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                <?php 
                                                   if ($abc->bfrwrkpic != '') {
                                                   ?>
                                                <a href="images/dpr/<?php echo $abc->bfrwrkpic; ?>" target="_blank">
                                                <img src="images/dpr/<?php echo $abc->bfrwrkpic; ?>" width="100px" height="100px">
                                                </a>
                                                <?php
                                                   }
                                                   else
                                                   {
                                                   echo "No Image";
                                                   }
                                                   ?>
                                             </div>
                                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                <?php
                                                   if ($abc->aftrwrkpic != '') {
                                                   ?>
                                                <a href="images/dpr/<?php echo $abc->aftrwrkpic; ?>" target="_blank">
                                                <img src="images/dpr/<?php echo $abc->aftrwrkpic; ?>" width="100px" height="100px">
                                                </a>
                                                <?php
                                                   }
                                                     else
                                                   {
                                                     echo "No Image";
                                                   }
                                                   ?>
                                             </div>
                                          </div>
                                       </div>
                                   
                                    <?php 
                                  if($abc->prjproblemss!=''){
                                  ?>
                                       <div class="bg-danger m-0 mb-2 row">
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                             <h4 class="fw-bolder">Having any payment related issue or material issue or any other problems</h4>
                                          </div>
                                       </div>
                                       <div class="row">
                                          <div class="clearfix"></div>
                                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <p class="fw-bolder"> <?php echo $abc->prjproblemss;?></p>
                                              </div>
                                          </div>
                                       </div>                                   
                                   <?php
                                      }                                     
                                     $created_on = date('Y-m-d', strtotime($abc->created_on));

                                $aset_dtls=mysqli_query($con,"SELECT aset_vehicle_report.* FROM special_case_dpr 
                           LEFT JOIN aset_vehicle_report ON special_case_dpr.created_on = aset_vehicle_report.created_time 
                           WHERE aset_vehicle_report.date = '$ldate' AND aset_vehicle_report.updated_by = '$created_by' AND special_case_dpr.created_on= '$abc->created_on' GROUP BY special_case_dpr.created_on");
                           
                                         while($fect_dt=mysqli_fetch_object($aset_dtls)){
                                      ?>
                                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                                        <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">
                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="workdtls">Asset Number: </label>
                                                <?php if(isset($fect_dt->aset_no)){ echo $fect_dt->aset_no;}?>
                                             </div>
                                           </div>
                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="created_on">Asset Name: </label>
                                                <?php  echo $fect_dt->vname;?>
                                             </div>
                                           </div>
                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="status">Total Reading: </label>
                                                <?php  echo $fect_dt->pr_reading;?>
                                             </div>
                                           </div>
                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                             <div class="form-group">
                                                <label for="created_on">Today's Reading: </label>
                                                <?php  echo $fect_dt->reading;?>
                                             </div>
                                           </div>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group">

                                                <label for="created_on">Today's Photo: </label>
                                                <?php
                                                   if ($fect_dt->today_image != '') {
                                                   ?>
                                                <a href="images/dpraset/<?php echo $fect_dt->today_image; ?>" target="_blank">
                                                <img src="images/dpraset/<?php echo $fect_dt->today_image; ?>" width="100px" height="100px">
                                                </a>
                                                <?php
                                                   }
                                                     else
                                                   {
                                                     echo "No Image";
                                                   }
                                                   ?>
                                             </div>
                                         </div>
                                         </div>
                                        </div>
                                        <?php
                                        } 
                                        ?>
                                    </div>
                                     <?php } ?>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
             <div class="row">
    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
        <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Unavailability Times:</h5>
        </div>
        <!-- /.panel-heading -->
        <div class="p-1 panel-body mb-2">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="bg-success">
                            <th style="width: 73px;">Sl. NO</th>
                            <th>From Time</th>
                            <th>To Time</th>
                            <th>Time Taken</th>
                            <th>Remarks</th>
                            <th>Activities</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sl_no = 1;
                        // Fetch and display internet status
                        $intrnet = mysqli_query($con, "SELECT * FROM `api_user_internet_status` WHERE `user_id`='$mygetDt->created_by' AND `date`='$ldate' AND `remarks`!='' ");
                        while ($internetdtls = mysqli_fetch_object($intrnet)) {
                        ?>
                        <tr>
                            <td><?php echo $sl_no++; ?></td>
                            <td><?php echo $internetdtls->created_on; ?></td>
                            <td><?php echo $internetdtls->ended_on; ?></td>
                            <td><?php echo $internetdtls->time_gap; ?></td>
                            <td><?php echo $internetdtls->remarks; ?></td>
                            <td><?php echo "INTERNET OFF"; ?></td>
                        </tr>
                        <?php 
                        }
                        
                        // Fetch and display GPS status
                        $gps = mysqli_query($con, "SELECT * FROM `api_user_gps_status` WHERE `user_id`='$mygetDt->created_by' AND `date`='$ldate' AND gps='GPS OFF' AND `remarks`!='' ");
                        while ($gpsdtls = mysqli_fetch_object($gps)) {
                        ?>
                        <tr>
                            <td><?php echo $sl_no++; ?></td>
                            <td><?php echo $gpsdtls->created_on; ?></td>
                            <td><?php echo $gpsdtls->ended_on; ?></td>
                            <td><?php echo $gpsdtls->time_gap; ?></td>
                            <td><?php echo $gpsdtls->remarks; ?></td>
                            <td><?php echo $gpsdtls->gps; ?></td>
                        </tr>
                        <?php 
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> All Stoppages & Visit Trail:</h5>
                </div>
                <div class="p-1 panel-body">
                        <div class="table-responsive scroll-sm" style="overflow-y: auto; overflow-x: auto;max-height: 425px;overscroll-behavior: contain;">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr class="bg-success">
                                        <th style="width: 73px;">Sl. NO</th>
                                        <th>From Time</th>
                                        <th>To Time</th>
                                        <th>Time Taken(in hrs)</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Stoppage Name</th>
                                        <th>Stoppage Purpose</th>
                                        <th>Stoppage Category</th>
                                        <th>Attachment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                               <tbody>
                                <?php 
                                // First Stage: Processing `api_user_location` table
                                $sql1 = "SELECT api_user_location.*, A.fullname
                                         FROM mstr_emp A 
                                         INNER JOIN api_user_location ON A.id = api_user_location.user_id 
                                         WHERE api_user_location.date = '$ldate' 
                                         AND api_user_location.user_id = '$mygetDt->created_by'";
                                $query1 = mysqli_query($con, $sql1);
                                $i = 1; // Initialize the serial number
                                $stoppageNames = []; // Initialize an empty array to store stoppage names
                                while($fetchDeta = mysqli_fetch_object($query1)) {
                                    $seconds = strtotime($fetchDeta->end_time) - strtotime($fetchDeta->created_on);
                                    if($seconds > 600) {
                                        $sql2 = "SELECT * FROM mstr_emp WHERE id = '$fetchDeta->user_id'";
                                        $query2 = mysqli_query($con, $sql2);
                                        $fetchUserDeta = mysqli_fetch_object($query2);

                                        $condition = $fetchUserDeta->mstr_ref_id != 0 ? 
                                                     'hr_employee_service_register.ref_id = ' . $fetchUserDeta->mstr_ref_id : 
                                                     'hr_employee_service_register.emp_name = ' . $fetchDeta->user_id;

                                        $sql2 = "SELECT hr_department.dept_name 
                                                 FROM hr_department 
                                                 INNER JOIN hr_employee_service_register ON hr_department.id = hr_employee_service_register.department_id
                                                 WHERE $condition";
                                        $query2 = mysqli_query($con, $sql2);
                                        $fetchDepartDeta = mysqli_fetch_object($query2);

                                        $flgg = 0;
                                        $sql3 = "SELECT * FROM api_sur_stoppage WHERE stoppage_stage = 2";                        
                                        $query3 = mysqli_query($con, $sql3);
                                        while($fetchStoppage = mysqli_fetch_object($query3)) {
                                            $siteLat = $fetchStoppage->stoppage_lat;             
                                            $siteLng = $fetchStoppage->stoppage_lng;                              
                                            $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000; 
                                            if($dist <= $fetchStoppage->stoppage_radius) {
                                                $flgg = 1;
                                                $stoppage_name = $fetchStoppage->stoppage_name;
                                                break;
                                            }
                                        }

                                        $flg = 0;
                                        $siteid='';
                                        if($flgg == 0) {
                                            $sql2 = "SELECT * FROM api_sur_upstoppage";                        
                                            $query2 = mysqli_query($con, $sql2);
                                            while($fetchStoppage = mysqli_fetch_object($query2)) {
                                                $siteLat = $fetchStoppage->upstoppage_lat;             
                                                $siteLng = $fetchStoppage->upstoppage_lng;  
                                                $siteid = $fetchStoppage->upstoppage_id;
                                                $dist = getDistance($siteLat, $siteLng, $fetchDeta->latitude, $fetchDeta->longitude) * 1000;                    
                                                if($dist <= 200) {
                                                    $flg = 1;
                                                    $appr = ($fetchStoppage->status != '2') ? 0 : 1;
                                                    $upstoppage_name = $fetchStoppage->upstoppage_name;
                                                    //$upstoppage_name = $fetchStoppage->upstoppage_lat.','. $fetchStoppage->upstoppage_lng;
                                                    break;
                                                }
                                            }
                                        }
                                        $sql12 = "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-specialcasedprpurpose' AND id='$fetchDeta->stoppagePur'";
                                        $result12 = mysqli_query($con, $sql12);
                                        $stoppagePurpose = mysqli_fetch_object($result12)->mstr_type_name;

                                        $sql123 = "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-specialcasedprcategory' AND id='$fetchDeta->stoppageCat'";
                                        $result123 = mysqli_query($con, $sql123);
                                        $stoppageCategory = mysqli_fetch_object($result123)->mstr_type_name;

                                        $stoppageName = '';
                                        if ($flgg == 1) {
                                            $stoppageName = "<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $stoppage_name . "</b>";
                                        } else if ($flg == 1) {
                                            $stoppageName = "<b>" . round($dist, 0) . "</b> Meter Away from <b>" . $upstoppage_name . "</b>";
                                            if ($appr == 0) {
                                                $stoppageName .= '<b><i>Pending for approval</i></b>';
                                            }
                                        } 
                                        /*else if ($fetchDeta->identified_stopage != "") {
                                            $stoppageName = $fetchDeta->identified_stopage;
                                        }*/else{
                                             $stoppageName ="UNPLANNED STOP";
                                        }
                                        $ftch_att = mysqli_query($con, "SELECT upstoppage_id,stoppageAtt FROM dpr_all_stoppage WHERE upstoppage_lat='$fetchDeta->latitude' AND upstoppage_lng='$fetchDeta->longitude'");
                                        $get_attch = mysqli_fetch_object($ftch_att)->stoppageAtt;
                                        $filename = basename($get_attch);
                                         $image_path = '../site_user_pic/' . $get_attch;
                                        $ftch_lola = mysqli_query($con, "SELECT langitude,longitude FROM `image_device_information` WHERE user_pic='$filename'");
                                        $get_lola = mysqli_fetch_object($ftch_lola);
                                         if (!empty($stoppageName)) {
                                                $stoppageNames[] = trim($stoppageName); // Trim to remove any leading/trailing spaces
                                            }
                                        ?>
                                        <tr class="bg-success">
                                            <td><?= $i++; ?></td>
                                            <td><?= $fetchDeta->created_on; ?></td>
                                            <td><?= $fetchDeta->end_time; ?></td>
                                            <td><?= $fetchDeta->time_taken; ?></td>
                                            <td>
                                                <?php if ($fetchDeta->latitude != $get_lola->langitude): ?>
                                                    <span class="error-span" onclick="showError('Longitude value is different in the attachment, i.e.<?php echo $get_lola->langitude;?>');" style="color: red;"><?= $fetchDeta->latitude; ?></span>
                                                <?php else: ?>
                                                    <?= $fetchDeta->latitude; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($fetchDeta->longitude != $get_lola->longitude): ?>
                                                    <span class="error-span" onclick="showError('Longitude value is different in the attachment, i.e.<?php echo $get_lola->longitude;?>');" style="color: red;"><?= $fetchDeta->longitude; ?></span>
                                                <?php else: ?>
                                                    <?= $fetchDeta->longitude; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $stoppageName; ?></td>
                                            <td><?= $stoppagePurpose; ?></td>
                                            <td><?= $stoppageCategory; ?></td>
                                            <td>
                                                <a href="<?php echo $image_path; ?>" target="_blank">
                                                 <img src="<?php echo $image_path; ?>" width="80px" height="80px">
                                                 </a>
                                            </td>
                                            <td>
                                               <?php  if($fetchDeta->stopage_type == 'Official'){ ?>
                                                 <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?=$fetchDeta->id?>">Update</button>
                                               <?php } ?>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="myModal<?=$fetchDeta->id?>" role="dialog">
                                <form action="" id="myfrm<?=$fetchDeta->id?>" method="post" class="row<?=$fetchDeta->id?>">
                                <!-- <form action="" class="row<?=$fetchDeta->id?>" method="post" id="myfrm<?=$fetchDeta->id?>"> -->
                                    <div class="modal-dialog modal-md">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                <h4 class="modal-title">Highlight Unplanned Stoppage</h4>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 form-group">
                                                        <label for="stoppageName">Stoppage Name:</label>
                                                        <input type="hidden" class="form-control" id="mypldate" name="mypldate" value="<?=$fetchDeta->date?>" readonly>
                                                        <input type="text" name="stoppageName" class="form-control" id="stoppageName" value="<?=$fetchDeta->identified_stopage?>" required>
                                                    </div>
                                                        <div class="col-md-6 form-group">
                                                            <label for="stoppageType">Stoppage Type:</label>
                                                         <input type="text" name="stoppageType" class="form-control" value="<?= $fetchDeta->stopage_type ?>" id="stoppageType<?= $fetchDeta->id ?>" readonly>

                                                        </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="stoppagePurpose">Stoppage Purpose:</label>
                                                    <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose" readonly><?=$fetchDeta->stopage_purpose?></textarea>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 form-group">
                                                        <label for="stoppageLat">Latitude:</label>
                                                        <input type="text" class="form-control" name="stoppageLat" id="stoppageLat" value="<?= $fetchDeta->latitude ?>" readonly>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label for="stoppageLng">Longitude:</label>
                                                        <input type="text" class="form-control" name="stoppageLng" id="stoppageLng" value="<?= $fetchDeta->longitude ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <input type="hidden" class="form-control" name="id" value="<?= $fetchDeta->id ?>" readonly>
                                                    <input type="hidden" class="form-control" name="site_id" value="<?= $siteid ?>" readonly>
                                                    <input type="hidden" class="form-control" name="UserId" value="<?= $fetchDeta->user_id ?>" readonly>
                                                    <button type="submit" name="UpdateUPStoppage" class="btn btn-success" value="<?= $fetchDeta->id ?>">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        $("#myfrm<?=$fetchDeta->id?>").submit(function(e) {
                                            e.preventDefault();  // Prevent default form submission
                                            console.log("Form submission prevented"); // Debugging line
                                            $.ajax({
                                                type: "POST",
                                                url: "updt_stpge_edit.php",
                                                data: $('form.row<?=$fetchDeta->id?>').serialize(),
                                                success: function(data) {
                                                    console.log("AJAX success: " + data); // Debugging line
                                                    $("#myModal<?=$fetchDeta->id?>").modal("hide");
                                                    $("#myfrm<?=$fetchDeta->id?>")[0].reset();
                                                    //location.href = "alldpr.php";
                                                },
                                                error: function(jqXHR, textStatus, errorThrown) {
                                                    console.log("AJAX error: " + textStatus, errorThrown); // Debugging line
                                                }
                                            });
                                        });
                                    });
                                </script>
                                        <?php
                                    }
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                </div>


                     </div>
                      <?php 
                     define("API_KEY", "AIzaSyD2yKxsf9uvFjVs9CWeYN9BdI2ZtG3t6ls");
                     if(isset($_GET['created_by']))
                           {
                           $ldate=$_GET['pdate'];
                           $created_by=$_GET['created_by'];
                           $user_name=$_GET['name'];
                           }
                           else{
                           $ldate=date('Y-m-d');
                           $created_by=$_SESSION['ERP_SESS_ID'];
                           $user_name=$_SESSION['ERP_SESS_FULLNAME'];
                           }
                             $sql_phn="SELECT * FROM `api_user_phone_details` where `status`='1' and user_id='$created_by' and date='$ldate'";
                             $res_phn= mysqli_query($con,$sql_phn);
                             $row_phn = mysqli_fetch_assoc($res_phn);

                             $query2="SELECT status FROM `api_user_punchin` WHERE `user_id`='$created_by' and  `date`='$ldate' ";
                             $result2=mysqli_query($con , $query2);
                             $data2 = mysqli_fetch_assoc($result2);
                             $cc = count($data2);
                             $query_loc="SELECT * FROM `api_user_location` WHERE user_id='$created_by' and `date`='$ldate' and `status`='1'";
                             $result_loc=mysqli_query($con,$query_loc);
                             $query_loc2="SELECT * FROM `api_user_location` WHERE user_id='$created_by' and `date`='$ldate' and `status`='1'";
                             $result_loc2=mysqli_query($con , $query_loc2);
                             $data_loc2 = mysqli_fetch_array($result_loc2);
                         ?>
                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                     <?php
                                    $status2='';
                                    if ($cc == 0 || $data2->status=='0') 
                                     {
                                     echo  $status2="<center><span class='btn btn-danger mr-2 mt-1'>NO</span></center>";
                                     }
                                    else
                                     {
                                    echo  $status2="<center><span class='btn btn-success mr-2 mt-1'>YES</span></center>";
                                     }
                                     ?>
                         <a href="../tracker/map.php?user_id=<?php echo $created_by; ?>&date=<?php echo $ldate; ?>&name=<?php echo $fetch_apprv_name->fullname;?>" style="text-decoration:none;" ><div id="map-layer" style="position: relative;overflow: hidden;" class="mt-2"></div></a>
                  </div>
          </div> 
          <?php 
          $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `special_case_dpr_history` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`spcldpr_ref_id` ='$id' ORDER BY `id` DESC");
        if ($resultapp->num_rows > 0) {
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body scrollable-msg">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr class="bg-success" id="disp1">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Action By</th>
                                            <th>IP Address</th>
                                            <th>Date Time</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $emp_name =  $ftchappv->fullname;
                                            $stats = $ftchappv->status;
                                            $remark = $ftchappv->remark;
                                            $ip_address = $ftchappv->ip_address;
                                            $message_all = $ftchappv->dtlmsg;
                                            if ($remark != '') {
                                                $remark_stat = $remark;
                                            } else {
                                                //0- Raised , 2- Approved , 3- Recheck, 1 - Passed, 4-Rejected
                                                if ($ftchappv->approve_status == '0') {
                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                }
                                                if ($ftchappv->approve_status == '2') {
                                                    $remark_stat = "<b style='color:green;'>Approved</b>";
                                                }
                                                if ($ftchappv->approve_status == '3') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                                if ($ftchappv->approve_status == '1') {
                                                    $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                }
                                                if ($ftchappv->approve_status == '4') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                <td><?php echo $message_all; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
         <script>
     $('#emp_list').hide();
         var map;
         var address;
         var pathCoordinates = Array();
         var ploylineArray = Array();
        function initMap() {
              var countryLength;
              var mapLayer = document.getElementById("map-layer"); 
              var centerCoordinates = new google.maps.LatLng(<?php echo ($data_loc2['latitude'])?$data_loc2['latitude']:20.2399; ?>, <?php echo ($data_loc2['longitude'])?$data_loc2['longitude']:85.8086; ?>);
              var defaultOptions = { center: centerCoordinates, zoom: 14,mapTypeId: google.maps.MapTypeId.ROADMAP,zoomControlOptions: {
                    position: google.maps.ControlPosition.LEFT_BOTTOM
                },
             streetViewControlOptions: {
                    position: google.maps.ControlPosition.LEFT_BOTTOM
              },
            fullscreenControlOptions: {
                    position: google.maps.ControlPosition.LEFT_BOTTOM
                }
           }
            map = new google.maps.Map(mapLayer, defaultOptions);
            geocoder = new google.maps.Geocoder();
             var countryLength=<?php echo mysqli_num_rows($result_loc);?>;
              <?php
            if (mysqli_num_rows($result_loc)>0) {
            ?>
            <?php
            $i=1;
            while($data_latlong = mysqli_fetch_array($result_loc))
                {
                  if($data_latlong['latitude']!='' and $data_latlong['longitude']!=''){
            ?>  
                  var latitude = <?php echo $data_latlong['latitude']; ?>;
                  var longitude = <?php echo $data_latlong['longitude']; ?>;
                  pathCoordinates.push({lat: latitude, lng: longitude});
                new google.maps.Marker({
                              position: new google.maps.LatLng(latitude, longitude),
                              icon: {
                                path: google.maps.SymbolPath.CIRCLE,
                                scale: 3,
                                strokeColor: "#57b5e3",
                              },
                              map: map,
                              title: '<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>'
                          });
                  if(countryLength == pathCoordinates.length) {
                      drawPath();
                  }
              <?php
              if($i==1){
                ?>
                 new google.maps.Marker({
                    position: { lat: latitude, lng: longitude },
                    map,
                    label: {
                      text: "Start",
                      fontFamily: "Material Icons",
                      color: "#ffffff",
                      fontSize: "12px",
                    },
                    title: "Start the visit @<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",
                  });
                <?php
              }
              if($i==mysqli_num_rows($result_loc)){
                ?>
                 new google.maps.Marker({
                    position: { lat: latitude, lng: longitude },
                    map,
                   
                    label: {
                      text: "End",
                      fontFamily: "Material Icons",
                      color: "#ffffff",
                      fontSize: "12px",
                    },
                    title: "End the visit @<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",
                  });
                  
                <?php
              }
              $i++;
                  }   
                }
            }
            ?>  
        }
      function drawPath() {
        var symbolTwo = {
                            path: 'M-4,-4 L0,-8 L4,-4',
                            strokeColor: '#000000',
                            strokeWeight: 1
                        };
          for (var i = 0; i < pathCoordinates.length - 1; i++) {
              var line=new google.maps.Polyline({
                  path: [{lat: pathCoordinates[i].lat, lng: pathCoordinates[i].lng}, {lat: pathCoordinates[i + 1].lat, lng: pathCoordinates[i + 1].lng}],
                  strokeColor: '#000000',
                  strokeWeight: 1,
                  icons: [
                    {
                      icon: symbolTwo,
                      offset: "50%",
                    },
                  ],
                  map: map
            }); 
              ploylineArray.push(line);
          }
        }
           function searchEmployee(val)
         {
             var emp_name = val;
             if(emp_name!='')
             {
              $('#emp_list').show();
              $.ajax({
                url:"search_employee.php",
                data:{emp_name:emp_name},
                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $('#emp_list').html(resp);


                }

              });
            }
            else{
              $('#emp_list').hide();
            }

            
         }
         function setEmployeeId(empid)
         {
            $('#emp_list').hide();
            $('#employee_id').val(empid);
            LoadEmpMap();
         } 
         function getloadmap()
         {
            LoadEmpMap();
         }
         function LoadEmpMap()
         {
             var timeline_date = $('#timeline_date').val();
             var emp_id = $('#employee_id').val();

              $.ajax({
                url:"load_employee_roadmap.php",
                data:{timeline_date:timeline_date,emp_id:emp_id},
                type:'POST',
                beforeSend: function() {
                    $("#road_map_search").html('<img id="loading-image" src="img/loader.gif"/>');
                 },
                success:function(response) {

                  var resp = $.trim(response);

                  $('#road_map_search').html(resp);


                }

              });

            
         }
  </script>
 <script type="text/javascript">
      function getAddress(latitude,longitude,val){
        //address get from lat long
         var latlng =  new google.maps.LatLng(latitude, longitude);
          // This is making the Geocode request
          //var geocoder = new google.maps.Geocoder();
          geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
              if (status !== google.maps.GeocoderStatus.OK) {
              }
              // This is checking to see if the Geoeode Status is OK before proceeding
              if (status == google.maps.GeocoderStatus.OK) {
                  //console.log(results);
                  var address = results[0].formatted_address;
                  $('#unplanstop_address'+val).html(address);
              }
          });
      }
     </script>     

   <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap">
    </script>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>