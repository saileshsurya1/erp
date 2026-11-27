<?php require_once "../auth.php"; 
   require_once "../config.php";
   include_once "../workflownotif.php";
   include_once "../erp_reports/all_activity/function.php";
   error_reporting(0);
   ?>
   <?php
   require_once('../new_header.php');
   ?>
   <script>
    function showError(message) {
        alert(message);
    }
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
<?php
$module ="Maintenance";
$sub_module = "Maintenance DPR Approval";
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
   $erpid = $_SESSION["ERP_SESS_ID"];
   $ip = $_SERVER['REMOTE_ADDR'];
   $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");
   
   $res = mysqli_fetch_object($qry);
   
   $m_ref = $res->mstr_ref_id;
   
   if ($m_ref == 0) {
       $ftchmstrdata = mysqli_query(
           $con,
           "SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'"
       );
   } else {
       $ftchmstrdata = mysqli_query(
           $con,
           "SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'"
       );
   }
   
   $afmstrdata = mysqli_fetch_object($ftchmstrdata);
   
   $get_adminvalue = $user = "";
   
   if ($afmstrdata->loc_type == "office") {
       $get_adminvalue = $_SESSION["ERP_SESS_ID"];
   }
   
   if ($afmstrdata->loc_type == "project") {
       $user = $_SESSION["ERP_SESS_ID"];
   }
     $approved_on = date('Y-m-d H:i:s');
   
   if (isset($_POST["approve_btn"]) &&(isset($_POST["Present"]) ||isset($_POST["FirstHalf"]) ||isset($_POST["SecondHalf"]) != "")) {
       $getid = $_POST["id"];
       $pdate = $_POST["pdate"];
       $created_by = $_POST["created_by"];
      
       $query = mysqli_query(
           $con,
           "UPDATE `main_dpr` set `status`='1' ,`by_Approve_ID`='" .
               $_SESSION["ERP_SESS_ID"] .
               "',`approve_reason`='" .
               $_POST["reason_approve"] .
               "',`approval_date`='$approved_on',`ip_address`='$ip'
                WHERE `status`!='3' AND pdate='$pdate' AND  created_by='$created_by' "
       );
   
       $sqls = mysqli_query($con, "SELECT created_by,pdate,projectID,subprojectID FROM main_dpr where id=$getid");
   
       $data = mysqli_fetch_object($sqls);
   
       $created_ide = $data->created_by;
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
       $pdate = $data->pdate;
   
       $eq = mysqli_query(
           $con,
           "SELECT pname FROM `prj_project` WHERE id = '" . $data->projectID . "'  "
       );
   
       $efq = mysqli_fetch_object($eq);
   
       $prj_name = $efq->pname;
   
       $esq = mysqli_query(
           $con,
           "SELECT spname FROM `prj_subproject` WHERE `id`='" .
               $data->subprojectID .
               "' "
       );
   
       $efqs = mysqli_fetch_object($esq);
   
       $prj_names = $efqs->spname;
   
       $query_user_reviews = mysqli_query(
           $con,
           "UPDATE `main_dpr_admin_review` SET `read_status`='1'  WHERE `dpr_id` = '$getid' AND  `userID`='admin'"
       );
   
       if (isset($_POST["Present"]) && $_POST["Present"] == "Present") {
           $sss = mysqli_query(
               $con,
               "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' "
           );
       }
   
       if (isset($_POST["FirstHalf"]) && $_POST["FirstHalf"] == "FirstHalf") {
           $sss = mysqli_query(
               $con,
               "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' "
           );
       }
   
       if (isset($_POST["SecondHalf"]) && $_POST["SecondHalf"] == "SecondHalf") {
           $sss = mysqli_query(
               $con,
               "UPDATE `hr_attendance_mstr` SET `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_ide' AND pdate='$pdate' "
           );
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
       $abc = mysqli_query(
           $con,
           "SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_ide'"
       );
   
       $def = mysqli_fetch_object($abc);
   
       $lat = $def->upstoppage_lat;
   
       $long = $def->upstoppage_lng;
   
       $sst = mysqli_query(
           $con,
           "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'"
       );
           
       $amount = "";
   
       $created_id = $get_adminvalue;
   
       $apprv_id = $data->created_by;
   
       $msg =
           "Your DPR Request is Approved By " .
           $_SESSION["ERP_SESS_FULLNAME"] .
           " for DATE " .
           $pdate;
   
       $page_url = "maintenance/alldpr.php";
   
       sendWfnotification(
           $con,
           $msg,
           $getid,
           "Approve Message",
           "",
           $amount,
           $apprv_id,
           $page_url,
           $created_id
       );
       $module_dtls = "maintenance/dpr_approve.php?id=" . $getid . "&pdate=" . $pdate . "&created_by=" . $created_by;
                   $sts_dtls = "Approved"; // put action status details
                 storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_id);
            // include_once("dpr_cl.php");
   
       if ($_GET["ex"] == "1") {
           echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
       } elseif ($_GET["searchdpr"] == null) {
           echo '<script>location.href="alldpr.php"</script>';
       } else {
           echo "<script>history.go(-2)</script>";
       }
   }
   if (isset($_POST["approve_btn_aftrp"])) {
       $getid = $_POST["id"];
       $pdate = $_POST["pdate"];
       $created_by = $_POST["created_by"];
       $query = mysqli_query(
           $con,
           "UPDATE `main_dpr` set `status`='1' ,`by_Approve_ID`='" .
               $_SESSION["ERP_SESS_ID"] .
               "',`approve_reason`='" .
               $_POST["reason_approve_aftrp"] .
               "',`approval_date`='$approved_on',`apprv_type`='1',`ip_address`='$ip'
                WHERE `status`!='3' AND pdate='$pdate' AND  created_by='$created_by' "
       );
   
       $sqls = mysqli_query($con, "SELECT created_by,pdate,projectID,subprojectID FROM main_dpr where id=$getid");
   
       $data = mysqli_fetch_object($sqls);
   
       $created_ide = $data->created_by;
   
       $pdate = $data->pdate;
   
       $eq = mysqli_query(
           $con,
           "SELECT pname FROM `prj_project` WHERE id = '" . $data->projectID . "'  "
       );
   
       $efq = mysqli_fetch_object($eq);
   
       $prj_name = $efq->pname;
   
       $esq = mysqli_query(
           $con,
           "SELECT spname FROM `prj_subproject` WHERE `id`='" .
               $data->subprojectID .
               "' "
       );
   
       $efqs = mysqli_fetch_object($esq);
   
       $prj_names = $efqs->spname;
   
       $query_user_reviews = mysqli_query(
           $con,
           "UPDATE `main_dpr_admin_review` SET `read_status`='1'  WHERE `dpr_id` = '$getid' AND  `userID`='admin'"
       );
       $abc = mysqli_query(
           $con,
           "SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_ide'"
       );
   
       $def = mysqli_fetch_object($abc);
   
       $lat = $def->upstoppage_lat;
   
       $long = $def->upstoppage_lng;
   
       $sst = mysqli_query(
           $con,
           "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'"
       );
   
       $amount = "";
   
       $created_id = $get_adminvalue;
   
       $apprv_id = $data->created_by;
   
       $msg =
           "Your DPR Request is Approved By " .
           $_SESSION["ERP_SESS_FULLNAME"] .
           " for DATE " .
           $pdate;
   
       $page_url = "maintenance/alldpr.php";
   
       sendWfnotification(
           $con,
           $msg,
           $getid,
           "Approve Message",
           "",
           $amount,
           $apprv_id,
           $page_url,
           $created_id
       );
   $module_dtls = "maintenance/dpr_approve.php?id=" . $getid . "&pdate=" . $pdate . "&created_by=" . $created_by;
                   $sts_dtls = "Approved"; // put action status details
                 storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_id);
       if ($_GET["ex"] == "1") {
           echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
       } elseif ($_GET["searchdpr"] == null) {
           echo '<script>location.href="alldpr.php"</script>';
       } else {
           echo "<script>history.go(-2)</script>";
       }
   }
   if (isset($_POST["review_btn"])) {
       //for admin
   
       $getid = $_POST["id"];
   
       $pdate = $_POST["pdate"];
   
       $created_by = $_POST["created_by"];
       $reviewadmin = mysqli_real_escape_string($con, $_POST['comment_review']);

   
       $query1 = mysqli_query(
           $con,
           "UPDATE `main_dpr` set `status`='2',`ip_address`='$ip' WHERE `status`='0' AND pdate='$pdate' AND  created_by='$created_by' "
       );
   
       $query_user_review = mysqli_query(
           $con,
           "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '$getid' AND userID='user' "
       );
   
       $sqls = mysqli_query($con, "SELECT created_by,pdate,projectID,subprojectID FROM main_dpr where id=$getid");
   
       $data = mysqli_fetch_object($sqls);
   
       $pdate = $data->pdate;
   
       $eq = mysqli_query(
           $con,
           "SELECT pname FROM `prj_project` WHERE id = '" . $data->projectID . "'  "
       );
   
       $efq = mysqli_fetch_object($eq);
   
       $prj_name = $efq->pname;
   
       $esq = mysqli_query(
           $con,
           "SELECT spname FROM `prj_subproject` WHERE `id`='" .
               $data->subprojectID .
               "' "
       );
   
       $efqs = mysqli_fetch_object($esq);
   
       $prj_names = $efqs->spname;
   
       $review_qry = mysqli_query(
           $con,
           "INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid', '" .
               $_SESSION["ERP_SESS_ID"] .
               "', '$reviewadmin', 'admin') "
       );
   
       $amount = "";
   
       $created_id = $get_adminvalue;
   
       $apprv_id = $data->created_by;
   
       $msg =
           "Your DPR Request for Date " .
           $pdate .
           " is Reviewed By " .
           $_SESSION["ERP_SESS_FULLNAME"] .
           " ";
   
       $page_url = "maintenance/sss.php";
   
       sendWfnotification(
           $con,
           $msg,
           $getid,
           "Recheck Message",
           "",
           $amount,
           $apprv_id,
           $page_url,
           $created_id
       );
   $module_dtls = "maintenance/dpr_approve.php?id=" . $getid . "&pdate=" . $pdate . "&created_by=" . $created_by;
                   $sts_dtls = "Review"; // put action status details
                 storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_id);
       if ($_GET["ex"] == "1") {
           echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
       } elseif ($_GET["searchdpr"] == null && $review_qry == true) {
           echo '<script>location.href="alldpr.php"</script>';
       } else {
           echo "<script>history.go(-2)</script>";
       }
   }
   
   if (isset($_POST["review_user_submit"])) {
       //for user
   
       $getid = $_POST["main_user"];
   
       $pdate = $_POST["pdate"];
   
       $created_by = $_POST["created_by"];
        $review = mysqli_real_escape_string($con, $_POST['user-review']);

       $updt_read_sts = mysqli_query(
           $con,
           "UPDATE `main_dpr_admin_review` set `read_status`='1'  WHERE  dpr_id = '$getid' AND userID='admin' "
       );
   
       $sqls = mysqli_query($con, "SELECT created_by,pdate,projectID,subprojectID FROM main_dpr where id=$getid");
   
       $data = mysqli_fetch_object($sqls);
   
       $pdate = $data->pdate;
   
       $eq = mysqli_query(
           $con,
           "SELECT pname FROM `prj_project` WHERE id = '" . $data->projectID . "'  "
       );
   
       $efq = mysqli_fetch_object($eq);
   
       $prj_name = $efq->pname;
   
       $esq = mysqli_query(
           $con,
           "SELECT spname FROM `prj_subproject` WHERE `id`='" .
               $data->subprojectID .
               "' "
       );
   
       $efqs = mysqli_fetch_object($esq);
   
       $prj_names = $efqs->spname;
   
       $ftchmstrdata = mysqli_query(
           $con,
           "SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')"
       );
   
       while ($rows = mysqli_fetch_object($ftchmstrdata)) {
           $get_data[] = $rows->empID;
       }
   
       $frstapprvr = implode(",", $get_data);
   
       $review_user_qry = mysqli_query(
           $con,
           "INSERT INTO main_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('$getid','" .
               $_SESSION["ERP_SESS_ID"] .
               "', '$review', 'user') "
       );
   
       $amount = "";
   
       $apprv_id = $frstapprvr;
   
       $created_id = $data->created_by;
   
       $msg =
           "This DPR Request is Replayed By " .
           $_SESSION["ERP_SESS_FULLNAME"] .
           " for DATE " .
           $pdate .
           " ";
   
       $page_url = "maintenance/alldpr.php";
   
       sendWfnotification(
           $con,
           $msg,
           $getid,
           "Recheck Message",
           "",
           $amount,
           $apprv_id,
           $page_url,
           $created_id
       );
       $module_dtls = "maintenance/dpr_approve.php?id=" . $getid . "&pdate=" . $pdate . "&created_by=" . $created_by;
                   $sts_dtls = "Review"; // put action status details
                 storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_id);
       if ($_GET["ex"] == "1") {
           echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
       } elseif ($_GET["searchdpr"] == null && $review_user_qry == true) {
           echo '<script>location.href="alldpr.php"</script>';
       } else {
           echo "<script>history.go(-2)</script>";
       }
   }
   
   if (isset($_POST["cancel_btn"])) {
       $getid = $_POST["id"];
       $pdate = $_POST["pdate"];
       $created_by = $_POST["created_by"];
       $query = mysqli_query(
           $con,
           "UPDATE `main_dpr` set `status`='3' ,`by_Approve_ID`='" .
               $_SESSION["ERP_SESS_ID"] .
               "',`approve_reason`='" .
               $_POST["reason_cancel"] .
               "' ,`approval_date`='$approved_on',`ip_address`='$ip'
                WHERE pdate='$pdate' AND  created_by='$created_by' "
       );
   
       $sqls = mysqli_query($con, "SELECT created_by,pdate,projectID,subprojectID FROM main_dpr where id=$getid");
   
       $data = mysqli_fetch_object($sqls);
   
       $pdate = $data->pdate;
   
       $created_ide = $data->created_by;
       $eq = mysqli_query(
           $con,
           "SELECT pname FROM `prj_project` WHERE id = '" . $data->projectID . "'  "
       );
   
       $efq = mysqli_fetch_object($eq);
   
       $prj_name = $efq->pname;
   
       $esq = mysqli_query(
           $con,
           "SELECT spname FROM `prj_subproject` WHERE `id`='" .
               $data->subprojectID .
               "' "
       );
   
       $efqs = mysqli_fetch_object($esq);
   
       $prj_names = $efqs->spname;
       $query_user_reviews = mysqli_query(
           $con,
           "UPDATE `main_dpr_admin_review` SET `read_status`='1'  WHERE `dpr_id` = '$getid' AND  `userID`='admin' "
       );
   
       $amount = "";
   
       $created_id = $get_adminvalue;
   
       $apprv_id = $data->created_by;
   
       $msg =
           "Your DPR Request is Rejected By " .
           $_SESSION["ERP_SESS_FULLNAME"] .
           " for DATE " .
           $pdate .
           " ";
   
       $page_url = "maintenance/alldpr.php";
   
       sendWfnotification(
           $con,
           $msg,
           $getid,
           "Reject Message",
           "",
           $amount,
           $apprv_id,
           $page_url,
           $created_id
       );
         $module_dtls = "maintenance/dpr_approve.php?id=" . $getid . "&pdate=" . $pdate . "&created_by=" . $created_by;
                   $sts_dtls = "Cancel"; // put action status details
                 storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip, $created_id);
       if ($_GET["ex"] == "1") {
           echo '<script>location.href="../approvals/pendingapprovals.php"</script>';
       } elseif ($_GET["searchdpr"] == null) {
           echo '<script>location.href="alldpr.php"</script>';
       } else {
           echo "<script>history.go(-2)</script>";
       }
   }
?>

    <title>Maintenance DPR Approval: Suryam Group</title>
    <link rel="shortcut icon" href="../images/favicon.png" />
       <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                         <h4 class="alert-success p-3 fw-bolder">MAINTENANCE DPR APPROVAL
                            <span class="float-right list_icon mt-1">
                                <a href="#" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                            </span>
                         </h4>
                      </div>
                </div>

           
            <?php  
                  $id=$_GET['id'];
                  
                  $created_by=$_GET['created_by'];
                  
                  $ldate=$_GET['pdate'];
                  
                  $getDt=mysqli_query($con,"SELECT * FROM main_dpr WHERE `created_by`='$created_by' AND `pdate`='$ldate' ORDER BY id DESC");
                  
                  $mygetDt=mysqli_fetch_object($getDt);
                  
                  $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->created_by."' ");
                  
                  $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
            ?>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel tabbed-panel panel-danger">
                         
                         <div class="panel-heading clearfix">
                    <h4 class="fw-bolder modal-title mr-3 pull-left"><?php echo $fetch_apprv_name->fullname." (".$ldate.")";?></h4>
                    <?php
                     $getatt=mysqli_query($con,"SELECT in_status,in_app_status,out_status,out_app_status FROM `hr_attendance_mstr` WHERE pdate='$ldate' AND mstr_emp_id='$created_by'");
                     $getatt_dtls=mysqli_fetch_object($getatt);

                     if($getatt_dtls->in_status== '1' && $getatt_dtls->in_app_status== '1' && $getatt_dtls->out_status== '1' && $getatt_dtls->out_app_status== '1'){
                      ?>
                      <p class="fw-bolder pt-1">Present</p>
                   <?php   }if($getatt_dtls->in_status== '0' && $getatt_dtls->in_app_status== '0' && $getatt_dtls->out_status== '1' && $getatt_dtls->out_app_status== '1'){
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
                        <div class="panel-body p-1">
                          <div class="tab-pane fade in active">
                             <?php
                                $xyz=mysqli_query($con,"SELECT 
                                                        a.*, b.sname, c.distname, d.blockname, e.gpname, f.villagename, g.fullname, h.pname, i.spname 
                                                    FROM 
                                                        `main_dpr` a
                                                    LEFT JOIN 
                                                        `prj_state` b ON a.`sid` = b.`id`
                                                    LEFT JOIN 
                                                        `prj_district` c ON a.`did` = c.`id`
                                                    LEFT JOIN 
                                                        `prj_block` d ON a.`bid` = d.`id`
                                                    LEFT JOIN 
                                                        `prj_gpanchayat` e ON a.`gid` = e.`id`
                                                    LEFT JOIN 
                                                        `prj_village` f ON a.`vid` = f.`id`
                                                    LEFT JOIN 
                                                        `mstr_emp` g ON a.`created_by` = g.`id`
                                                    LEFT JOIN 
                                                        `prj_project` h ON a.`projectID` = h.`id`
                                                    LEFT JOIN 
                                                        `prj_subproject` i ON a.`subprojectID` = i.`id`
                                                    WHERE 
                                                        a.`created_by` = '$created_by' 
                                                        AND a.`pdate` = '$ldate'  
                                                    ORDER BY 
                                                        a.`id` DESC");
                                
                                while($abc=mysqli_fetch_object($xyz)){
                                if($abc->projectID!='0' && $abc->subprojectID!='0'){
                                ?> 
                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-0">
                                <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="pono">Project Name: </label>
                                         <?php if(isset($abc->pname)){ echo $abc->pname;}?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="loa_date">Sub Project Name: </label>
                                         <?php if(isset($abc->spname)){ echo $abc->spname;}?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">State Name: </label>
                                         <?php if(isset($abc->sname)){ echo $abc->sname; }?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">District Name: </label>
                                         <?php if(isset($abc->distname)){ echo $abc->distname; }?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">Block Name: </label>
                                         <?php if(isset($abc->blockname)){ echo $abc->blockname; }?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">Gramapanchayat Name: </label>
                                         <?php if(isset($abc->gpname)){ echo $abc->gpname; }?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">Village Name: </label>
                                         <?php if(isset($abc->villagename)){ echo $abc->villagename; }?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">Created date: </label>
                                         <?php if(isset($abc->created_on)){ echo $abc->created_on; } ?>
                                      </div>
                                   </div>
                                   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                         <label for="unit_value">Status: </label>
                                         <?php
                                            if($abc->status==1){
                                            
                                             echo "<b style='color:green;'>Approved</b>";
                                            
                                            }
                                            
                                            if($abc->status==0){
                                            
                                             echo "<b style='color:red;'>Pending</b>";
                                            
                                            }
                                            
                                            if($abc->status==2){
                                            
                                             echo "<b style='color:blue;'>Review</b>";
                                            
                                            }
                                            
                                            if($abc->status==3){
                                            
                                             echo "<b style='color:#5b6eb7;'>Rejected </b>";
                                            
                                            }
                                            
                                             ?>
                                      </div>
                                   </div>
                                   
                                </div>
                                <div class="bg-dark m-0 mb-2 row">
                                   <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                      <h4 class="fw-bolder">Work Details</h4>
                                   </div>
                                   <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                      <h4 class="fw-bolder">Photo Before Work</h4>
                                   </div>
                                   <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                      <h4 class="fw-bolder">Photo After Work</h4>
                                   </div>
                                </div>
                                <div class="row">
                                   <div class="clearfix"></div>
                                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                         <p class="fw-bolder"> <?php echo $abc->workdtls;?></p>
                                      </div>
                                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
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
                                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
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
                                   $aset_dtls=mysqli_query($con,"SELECT aset_vehicle_report.* FROM main_dpr 
                                   
                                   LEFT JOIN aset_vehicle_report ON main_dpr.created_on = aset_vehicle_report.created_time 
                                   
                                   WHERE aset_vehicle_report.date = '$ldate' AND aset_vehicle_report.updated_by = '$created_by' AND main_dpr.created_on= '$abc->created_on' GROUP BY main_dpr.created_on");
                                   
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
                              <?php }
                                else

                         {?>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                           <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="workdtls">Reason for No Work: </label>
                                    <?php if(isset($abc->workdtls)){ echo $abc->workdtls; } ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="created_on">Created date: </label>
                                    <?php  echo $abc->created_on;  ?>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="status">Status: </label>
                                    <?php
                                       if($abc->status==1){
                                       
                                       
                                       
                                        echo "<b style='color:green;'>Approved</b>";
                                       
                                       
                                       
                                       }
                                       
                                       
                                       
                                       
                                       
                                       
                                       
                                       if($abc->status==0){
                                       
                                       
                                       
                                        echo "<b style='color:red;'>Pending</b>";
                                       
                                       
                                       
                                       }
                                       
                                       
                                       
                                       if($abc->status==2){
                                       
                                       
                                       
                                        echo "<b style='color:blue;'>Review</b>";
                                       
                                       
                                       
                                       }
                                       
                                       
                                       
                                       if($abc->status==3){
                                       
                                       
                                       
                                        echo "<b style='color:#5b6eb7;'>Rejected </b>";
                                       
                                       
                                       
                                       }
                                       
                                       
                                       
                                       ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                           <?php }                                     }
                            ?>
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
                                                    $appr = $fetchStoppage->status != '2' ? 0 : 1;
                                                    $upstoppage_name = $fetchStoppage->upstoppage_name;
                                                    break;
                                                }
                                            }
                                        }
                                        $sql12 = "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprpurpose' AND id='$fetchDeta->stoppagePur'";
                                        $result12 = mysqli_query($con, $sql12);
                                        $stoppagePurpose = mysqli_fetch_object($result12)->mstr_type_name;

                                        $sql123 = "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-maintenancedprcategory' AND id='$fetchDeta->stoppageCat'";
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
                                        } else if ($fetchDeta->identified_stopage != "") {
                                            $stoppageName = $fetchDeta->identified_stopage;
                                        }
                                        $ftch_att = mysqli_query($con, "SELECT upstoppage_id,stoppageAtt FROM dpr_all_stoppage WHERE upstoppage_lat='$fetchDeta->latitude' AND upstoppage_lng='$fetchDeta->longitude'");
                                        $get_attch = mysqli_fetch_object($ftch_att)->stoppageAtt;
                                        $filename = basename($get_attch);
                                        $image_path = '../site_user_pic/' . $get_attch;
                                        $ftch_lola = mysqli_query($con, "SELECT langitude,longitude FROM `image_device_information` WHERE user_pic='$filename'");
                                        $get_lola = mysqli_fetch_object($ftch_lola);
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
                                               <?php
                                                //$erpid = $_SESSION['ERP_SESS_ID'];
                                                
                                                // Query the database
                                                 $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");

                                                
                                                // Check for query success
                                                if (!$ftchmstrdata) {
                                                    die("Query failed: " . mysqli_error($con));
                                                }
                                                
                                                // Fetch and process data
                                                $get_data = array();
                                                while ($rows = mysqli_fetch_object($ftchmstrdata)) {
                                                    $get_data[] = $rows->empID;
                                                }
                                                
                                                // Display button if session ID is in the fetched data
                                                if (in_array($erpid, $get_data)) {
                                                    ?>
                                                     <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?=$fetchDeta->id?>">Update</button>
                                                    <?php
                                                }
                                                ?>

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
                                                    <input type="hidden" class="form-control" name="site_id" value="<?= $siteid ?>" readonly>
                                                    <input type="hidden" class="form-control" name="id" value="<?= $fetchDeta->id ?>" readonly>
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
                  $slid = $created_by;
                  
                  $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
                  
                  $res = mysqli_fetch_object($qry);
                  
                  $m_ref = $res->mstr_ref_id;
                  
                  if($m_ref == 0){
                  
                              $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                  
                  } else {
                  
                            $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                  
                   }
                  
                  $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                  
                   $loc_id = $afmstrdata->location_id; 
                  
                   $dept_id = $afmstrdata->department_id;
                  
                   $location_type = $afmstrdata->loc_type;
                  
                   $curmonth = date('m');
                  
                   $lastmonth = date('m', strtotime('-1 month'));
                  
                   if ($curmonth == '01') {
                         $current_year = date('Y') - 1;
                     } else {
                         $current_year = date('Y');
                     }
                  
                   // $unique_id= $dept_id.'-'.$location_type.'-'.$current_year.'-'.$lastmonth; 
                    // $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE x.hamd_req_id='$unique_id' AND y.mstr_id='$slid' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
                   $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.mstr_id='$slid' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");
                   $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                  
                  $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                  
                  if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                  
                  {
                  
                  $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                  
                  $month;
                  
                  $date = new DateTime($month);
                  
                  $date->modify('last day of this month');
                  
                  $ldt1 = $date->format('Y-m-d');
                  
                  $ldt = $ldt1;
                  
                  }
                  
                  else{
                  
                  $ldt = '2020-12-31';
                  
                  }
                  
                    if($ldate>$ldt){
                  
                        $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");
                  
                        while($rows = mysqli_fetch_object($ftchmstrdata))
                  
                        {
                  
                         $get_data[] = $rows->empID;
                  
                        }   
                  
                        $get_appv = mysqli_query($con,"SELECT id FROM main_dpr where pdate='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'");
                  
                        $num_count=mysqli_num_rows($get_appv);
                  
                        $appvstatus = mysqli_fetch_object($get_appv);
                  
                        $appfirstid=$get_data;
                  
                        if((in_array($erpid,$appfirstid))&&($num_count>0)){
                  
                        ?>
               <div class="panel-body">
                  <!-- Nav tabs -->
                  <div class="nav nav-pills">
                      <a class="btn btn-success" href="#tab_default1" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                      <a class="btn btn-info" href="#tab_default2" role="button" data-toggle="tab" aria-expanded="false">Review</a>
                      <a class="btn btn-danger" href="#tab_default3" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                   </div>
                  <!-- Tab panes -->
                  <div class="tab-content">
                     <div class="tab-pane fade in active" id="tab_default1">
                        <form method="post">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <br>
                                 <label for="pname">Message</label>
                                 <textarea  class="form-control" name="reason_approve"> </textarea>
                                 <div class="col-lg-12" style="margin-top: 20px;">
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label for="project">PLEASE SELECT ONE CHECKBOX <span>*</span></label>
                                       </div>
                                    </div>
                                    <div class="col-lg-2">
                                       <div class="form-group">
                                          <input type="checkbox" name="Present" id="Present" value="Present" class="maint" >
                                          <label for="Present" style="font-size: 13px;color: coral;">Present</label>
                                       </div>
                                    </div>
                                    <div class="col-lg-2">
                                       <div class="form-group">
                                          <input type="checkbox" name="FirstHalf" id="FirstHalf" value="FirstHalf" class="maint">
                                          <label for="FirstHalf" style="font-size: 13px;color: coral;">FirstHalf</label>
                                       </div>
                                    </div>
                                    <div class="col-lg-2">
                                       <div class="form-group">
                                          <input type="checkbox" name="SecondHalf" id="SecondHalf" value="SecondHalf" class="maint" >
                                          <label for="SecondHalf" style="font-size: 13px;color: coral;">SecondHalf</label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <?php 
                                 if($app_first  == '1'){ 
                                 
                                            ?>
                              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>
                              <?php }else{ ?>
                              <input type="submit" value="Approve" name="approve_btn" onclick="validateCheckboxes()" class="btn btn-success btn-md"/>
                              <?php 
                                 }
                                 
                                 ?> 
                              <script type="text/javascript">
                                 $(document).ready(function() {
                                 
                                 var checkboxes = document.querySelectorAll('input[type="checkbox"]');
                                 
                                 checkboxes.forEach(function(checkbox) {
                                 
                                   checkbox.addEventListener('click', function() {
                                 
                                     checkboxes.forEach(function(otherCheckbox) {
                                 
                                       if (otherCheckbox !== checkbox) {
                                 
                                         otherCheckbox.checked = false;
                                 
                                       }
                                 
                                     });
                                 
                                   });
                                 
                                 });
                                 
                                 });
                                 
                              </script>
                              <script>
                                 function validateCheckboxes() {
                                 
                                   var checkbox1 = document.getElementById("Present");
                                 
                                   var checkbox2 = document.getElementById("FirstHalf");
                                 
                                   var checkbox3 = document.getElementById("SecondHalf");
                                 
                                   
                                 
                                   if (!checkbox1.checked && !checkbox2.checked && !checkbox3.checked) {
                                 
                                     alert("Please select one checkbox");
                                 
                                         return false;
                                 
                                   }else{
                                 
                                     return true;
                                 
                                   }
                                 
                                 }
                                 
                              </script>
                           </div>
                        </form>
                     </div>
                     <div class="tab-pane fade in" id="tab_default2">
                        <form method="post" action="">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group"><br>
                                 <label for="pname">Message</label>
                                 <textarea  class="form-control" name="comment_review"> </textarea>
                              </div>
                              <input type="submit" value="Review" name="review_btn" class="btn btn-info btn-md"/>
                           </div>
                        </form>
                     </div>
                     <div class="tab-pane fade in" id="tab_default3">
                        <form method="post" action="">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group"><br>
                                 <label for="pname">Message</label>
                                 <textarea class="form-control" name="reason_cancel"></textarea>
                              </div>
                              <input type="submit" value="Cancel" name="cancel_btn" class="btn btn-danger btn-md"/>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
               <?php
                  }
                  ?>
               
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                  <tbody>
                                   <?php 
                                   
                                 
                                $resultapp = mysqli_query($con,"SELECT status,created_on,user_ip_address from `main_dpr` where id='$mygetDt->id'");
                                $a=1;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                     echo "<b style='color:orange;'>Raised</b>";
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->created_by."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->created_on!=NULL){ ?>
                                            <?php echo $mygetDt->created_on;?>
                                            <?php } ?></td>
                                        <td><?php echo"Please approve my DPR.";?></td>
                                        <td><?php if($mygetDt->user_ip_address!=NULL){ ?>
                                            <?php echo $mygetDt->user_ip_address;?>
                                            <?php } ?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                    ?>                           
                                 </tbody>
                                 <tbody>
                                     <?php  if ($mygetDt->status != '0' && $mygetDt->status != '2') {?>
                                   <?php 
                                $resultapp = mysqli_query($con,"SELECT status,approval_date,approve_reason,ip_address from `main_dpr` where id='$mygetDt->id'");
                                $a=2;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                    if($ftchappv->status == '1'){
                                                     echo "<b style='color:green;'>Approved</b>";
                                                     }
                                                    
                                                    if($ftchappv->status == '3'){
                                                    echo "<b style='color:red;'>Rejected</b>";
                                                    }
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->by_Approve_ID."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->approval_date!=NULL){ ?>
                                            <?php echo $mygetDt->approval_date;?>
                                            <?php } ?></td>
                                        <td><?=$mygetDt->approve_reason;?></td>
                                        <td><?php if($mygetDt->ip_address!=NULL){ ?>
                                            <?php echo $mygetDt->ip_address;?>
                                            <?php } ?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                }
                                    ?>                           
                                 </tbody>
                              </table>
                           </div>
                        </div>
                    </div>
                  </div>
               <?php
                  $getreview = mysqli_query($con, "SELECT * FROM `main_dpr_admin_review`  WHERE dpr_id='".$mygetDt->id."' ORDER BY dpr_id ASC");
                      if ($getreview->num_rows>0) 
                         {
      
                      echo "<h3><u>Reviews</u></h3>";
      
                      while ($fetchreview=mysqli_fetch_object($getreview)) 
      
                          {
      
                      $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");
      
                       $fetch_au_name = mysqli_fetch_object($admin_user_name);
      
                        echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";
      
                              }
      
                        
      
                     if ($_SESSION['ERP_SESS_ID']==$user) //for user
      
                      {
      
                     if($mygetDt->status==2) 
      
                      {
      
                   ?>
               <form method="post">
                  <input type="hidden" name="main_user" value="<?php echo $mygetDt->id; ?>">
                  <input type="hidden" name="dpr_date" value="<?php echo $mygetDt->pdate;?>">
                  <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                  <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>
                  <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">
               </form>
               <?php
                  }
                  
                  }
                  
                  }
                  
                  }
                  else{ 
                  
                  $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND  x.location_id=z.id AND z.loc_type='office')");
                  
                  while($rows = mysqli_fetch_object($ftchmstrdata))
                  
                  {
                  
                  $get_data[] = $rows->empID;
                  
                  }   
                  
                  $get_appv = mysqli_query($con,"SELECT id FROM main_dpr where pdate='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'");
                  
                  $num_count=mysqli_num_rows($get_appv);
                  
                  $appvstatus = mysqli_fetch_object($get_appv);
                  
                  $appfirstid=$get_data;
                  
                  if((in_array($erpid,$appfirstid))&&($num_count>0)){
                  
                  ?>
               <div class="panel-body">
                  <!-- Nav tabs -->
                 <div class="nav nav-pills">
          <a class="btn btn-success" href="#tab_default1" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
          <a class="btn btn-info" href="#tab_default2" role="button" data-toggle="tab" aria-expanded="false">Review</a>
          <a class="btn btn-danger" href="#tab_default3" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
       </div>
                  <!-- Tab panes -->
                  <div class="tab-content">
                     <div class="tab-pane fade in active" id="tab_default1">
                        <form method="post">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <br>
                                 <label for="pname">Message</label>
                                 <textarea  class="form-control" name="reason_approve_aftrp"> </textarea>
                              </div>
                              <h5 class="fw-bolder text-danger">Attendance is already processed for this month, You can Still approve the DPR,But It will not Consider as Present Day.</h5>
                              <?php 
                                 if($app_first  == '1'){ 
                                 
                                            ?>
                              <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>
                              <?php }else{ ?>
                              <input type="submit" value="Approve" name="approve_btn_aftrp" class="btn btn-success btn-md"/>
                              <?php 
                                 }
                                 
                                 ?>                                     
                           </div>
                        </form>
                     </div>
                     <div class="tab-pane fade in" id="tab_default2">
                        <form method="post" action="">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group"><br>
                                 <label for="pname">Message</label>
                                 <textarea  class="form-control" name="comment_review"> </textarea>
                              </div>
                              <input type="submit" value="Review" name="review_btn" class="btn btn-info btn-md"/>
                           </div>
                        </form>
                     </div>
                     <div class="tab-pane fade in" id="tab_default3">
                        <form method="post" action="">
                           <input type="hidden" name="id" value="<?php echo $mygetDt->id;?>">
                           <input type="hidden" name="pdate" value="<?php echo $mygetDt->pdate;?>">
                           <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                           <div class="col-lg-6">
                              <div class="form-group"><br>
                                 <label for="pname">Message</label>
                                 <textarea class="form-control" name="reason_cancel"></textarea>
                              </div>
                              <input type="submit" value="Cancel" name="cancel_btn" class="btn btn-danger btn-md"/>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
               <?php
                  }
                  ?>
              
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                       <th>IP Address</th>
                                    </tr>
                                 </thead>
                                  <tbody>
                                   <?php 
                                $resultapp = mysqli_query($con,"SELECT status,created_on,user_ip_address from `main_dpr` where id='$mygetDt->id'");
                                $a=1;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                     echo "<b style='color:orange;'>Raised</b>";
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->created_by."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->created_on!=NULL){ ?>
                                            <?php echo $mygetDt->created_on;?>
                                            <?php } ?></td>
                                        <td><?php echo"Please approve my DPR.";?></td>
                                        <td><?php if($mygetDt->user_ip_address!=NULL){ ?>
                                            <?php echo $mygetDt->user_ip_address;?>
                                            <?php } ?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                    ?>                           
                                 </tbody>
                                 <tbody>
                                     <?php  if ($mygetDt->status != '0' && $mygetDt->status != '2') {?>
                                   <?php 
                                $resultapp = mysqli_query($con,"SELECT status,approval_date,approve_reason,ip_address from `main_dpr` where id='$mygetDt->id'");
                                $a=2;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                    if($ftchappv->status == '1'){
                                                     echo "<b style='color:green;'>Approved</b>";
                                                     }
                                                    
                                                    if($ftchappv->status == '3'){
                                                    echo "<b style='color:red;'>Rejected</b>";
                                                    }
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->by_Approve_ID."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->approval_date!=NULL){ ?>
                                            <?php echo $mygetDt->approval_date;?>
                                            <?php } ?></td>
                                        <td><?=$mygetDt->approve_reason;?></td>
                                        <td><?php if($mygetDt->ip_address!=NULL){ ?>
                                            <?php echo $mygetDt->ip_address;?>
                                            <?php } ?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                     }
                                    ?>                           
                                 </tbody>
                              </table>
                           </div>
                        </div>
                    </div>
                  </div>
               <?php
                 
                  $getreview = mysqli_query($con, "SELECT * FROM `main_dpr_admin_review`  WHERE dpr_id='".$mygetDt->id."' ORDER BY dpr_id ASC");
                                  if ($getreview->num_rows>0) 
                                     {
                  
                                  echo "<h3><u>Reviews</u></h3>";
                  
                                  while ($fetchreview=mysqli_fetch_object($getreview)) 
                  
                                      {
                  
                                  $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");
                  
                                   $fetch_au_name = mysqli_fetch_object($admin_user_name);
                  
                                    echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";
                  
                                          }
                  
                                    
                  
                                 if ($_SESSION['ERP_SESS_ID']==$user) //for user
                  
                                  {
                  
                                 if($mygetDt->status==2) 
                  
                                  {
                  
                               ?>
               <form method="post">
                  <input type="hidden" name="main_user" value="<?php echo $mygetDt->id; ?>">
                  <input type="hidden" name="dpr_date" value="<?php echo $mygetDt->pdate;?>">
                  <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">
                  <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>
                  <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">
               </form>
               <?php  }
                  }
                  
                  }
                  }
                  
                ?>
         </div>
      </div>
      </section>
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../new_footer.php'); ?>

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
         
             // function fullscreen()
         
             //  {
         
             //    $('.sidebar').hide();
         
             //    $('#page-wrapper').css("margin-left","0px");
         
             //    $('#maxim').hide();
         
             //    $('#minim').show();
         
             //  } 
         
             //  function miniscreen()
         
             //  {
         
             //    $('.sidebar').show();
         
             //    $('#page-wrapper').css("margin-left","200px");
         
             //    $('#minim').hide();
         
             //    $('#maxim').show();
         
             //  }
         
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
         src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap"></script>
  
